<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Notification;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{

public function exportReportsPdf(Request $request)
{
    $reportType = $request->input('report_type', 'sales');

    $totalRevenue = Order::where('status', 'delivered')->sum('total_amount');

    $totalOrders = Order::count();

    $newFarmers = User::where('role', 'farmer')
        ->whereMonth('created_at', now()->month)
        ->count();

    $newCustomers = User::where('role', 'customer')
        ->whereMonth('created_at', now()->month)
        ->count();

    $newUsersTotal = $newFarmers + $newCustomers;

    $averageOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

    $ordersByStatus = Order::selectRaw('status, COUNT(*) as count')
        ->groupBy('status')
        ->pluck('count', 'status');

    $topProducts = OrderItem::selectRaw('product_id, SUM(quantity) as total_qty')
        ->with('product')
        ->groupBy('product_id')
        ->orderByDesc('total_qty')
        ->limit(10)
        ->get();

    $topFarmers = Order::selectRaw('users.name, SUM(orders.total_amount) as total_sales')
        ->join('order_items', 'orders.id', '=', 'order_items.order_id')
        ->join('products', 'order_items.product_id', '=', 'products.id')
        ->join('users', 'products.farmer_id', '=', 'users.id')
        ->where('orders.status', 'delivered')
        ->groupBy('products.farmer_id', 'users.id', 'users.name')
        ->orderByDesc('total_sales')
        ->limit(10)
        ->get();

    $usersReport = [
        'totalUsers' => User::count(),
        'totalFarmers' => User::where('role', 'farmer')->count(),
        'totalCustomers' => User::where('role', 'customer')->count(),
        'newThisMonth' => User::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count(),
        'recentUsers' => User::orderByDesc('created_at')->limit(10)->get(),
    ];

    $productsReport = [
        'totalProducts' => Product::count(),
        'availableProducts' => Product::where('status', 'available')->count(),
        'outOfStockProducts' => Product::where('stock_quantity', '<=', 0)->count(),
        'inventoryProducts' => Product::with('farmer')->orderByDesc('stock_quantity')->limit(10)->get(),
        'productSales' => OrderItem::selectRaw('product_id, SUM(quantity) as total_qty')
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get(),
    ];

    $pdf = Pdf::loadView('admin.reports-pdf', compact(
        'reportType',
        'totalRevenue',
        'totalOrders',
        'newUsersTotal',
        'newFarmers',
        'newCustomers',
        'averageOrderValue',
        'ordersByStatus',
        'topProducts',
        'topFarmers',
        'usersReport',
        'productsReport'
    ));

    return $pdf->download('admin-reports.pdf');
}
}
