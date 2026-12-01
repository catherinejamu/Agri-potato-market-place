<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Notification;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Admin - View all orders
    public function index()
    {
        $orders = Order::with(['orderItems.product.farmer', 'user'])->orderBy('created_at', 'desc')->get();
        return view('admin.orders', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,delivered,cancelled',
        ]);

        $previousStatus = $order->status;
        $newStatus = $request->status;

        if ($previousStatus === $newStatus) {
            return back()->with('info', 'Order status is already ' . ucfirst($newStatus) . '.');
        }

        $order->update(['status' => $newStatus]);

        // Notify the customer about the status update
        Notification::create([
            'user_id' => $order->user_id,
            'order_id' => $order->id,
            'title' => 'Order status updated',
            'message' => "Your order {$order->order_number} is now {$newStatus}.",
            'type' => 'order_status',
            'is_read' => false,
        ]);

        // Notify the farmer(s) if the order is confirmed
        if ($newStatus === 'confirmed') {
            $farmerIds = $order->orderItems
                ->map(fn($item) => $item->product?->farmer_id)
                ->filter()
                ->unique();

            foreach ($farmerIds as $farmerId) {
                Notification::create([
                    'user_id' => $farmerId,
                    'order_id' => $order->id,
                    'title' => 'New confirmed order',
                    'message' => "Order {$order->order_number} has been confirmed. Please check the order details.",
                    'type' => 'order_confirmed',
                    'is_read' => false,
                ]);
            }
        }

        return back()->with('success', 'Order status updated to ' . ucfirst($newStatus) . '.');
    }

    // Admin - View reports
    public function reports(Request $request)
    {
        $reportType = $request->input('report_type', 'sales');

        // Total Revenue (delivered orders only)
        $totalRevenue = Order::where('status', 'delivered')
            ->sum('total_amount');

        // Total Orders
        $totalOrders = Order::count();

        // New Users this month
        $newFarmers = User::where('role', 'farmer')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $newCustomers = User::where('role', 'customer')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $newUsersTotal = $newFarmers + $newCustomers;

        // Average Order Value
        $averageOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        // Order Status Distribution
        $ordersByStatus = Order::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        // Top Products by sales volume
        $topProducts = OrderItem::selectRaw('product_id, SUM(quantity) as total_qty')
            ->with('product')
            ->groupBy('product_id')
            ->orderByRaw('SUM(quantity) DESC')
            ->limit(10)
            ->get();

        // Top Farmers by sales
        $topFarmers = Order::selectRaw('users.name, SUM(orders.total_amount) as total_sales')
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('users', 'products.farmer_id', '=', 'users.id')
            ->where('orders.status', 'delivered')
            ->groupBy('products.farmer_id', 'users.id', 'users.name')
            ->orderByRaw('SUM(orders.total_amount) DESC')
            ->limit(10)
            ->get();

        // Recent Orders (last 10)
        $recentOrders = Order::with(['user', 'orderItems'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Daily revenue for last 30 days
        $dailyRevenue = Order::where('status', 'delivered')
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as revenue')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $orders = Order::with('orderItems')->get();

        $usersReport = [
            'totalUsers' => User::count(),
            'totalFarmers' => User::where('role', 'farmer')->count(),
            'totalCustomers' => User::where('role', 'customer')->count(),
            'newUsersThisMonth' => User::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'recentUsers' => User::orderByDesc('created_at')->limit(10)->get(),
        ];

        $productsReport = [
            'totalProducts' => Product::count(),
            'availableProducts' => Product::where('status', 'available')->count(),
            'outOfStockProducts' => Product::where('stock_quantity', '<=', 0)->count(),
            'inventoryProducts' => Product::with('farmer')
                ->orderByDesc('stock_quantity')
                ->limit(10)
                ->get(),
            'productSales' => OrderItem::selectRaw('product_id, SUM(quantity) as total_qty')
                ->with('product')
                ->groupBy('product_id')
                ->orderByDesc('total_qty')
                ->limit(10)
                ->get(),
        ];

        return view('admin.reports', compact(
            'orders',
            'totalRevenue',
            'totalOrders',
            'newFarmers',
            'newCustomers',
            'newUsersTotal',
            'averageOrderValue',
            'ordersByStatus',
            'topProducts',
            'topFarmers',
            'recentOrders',
            'dailyRevenue',
            'reportType',
            'usersReport',
            'productsReport'
        ));
    }

    // Customer - View my orders
    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('orderItems.product')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('myorders', compact('orders'));
    }

    // Customer - View one order details
    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['orderItems.product']);

        return view('order-details', compact('order'));
    }

    // Store new order
   public function store(Request $request)
{
    $request->validate([
        'delivery_address' => 'required|string|max:255',
    ]);

    $cart = session('cart', []);

    if (empty($cart)) {
        return redirect()->route('cart')->with('error', 'Your cart is empty.');
    }

    // Store checkout data temporarily in session
    session([
        'checkout_data' => [
            'delivery_address' => $request->delivery_address,
            'total_amount' => $request->total_amount,
        ]
    ]);

    return redirect()->route('payment.page');
}
}

