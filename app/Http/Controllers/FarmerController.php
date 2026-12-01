<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Farmer;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class FarmerController extends Controller
{
    // Farmer Dashboard
    public function index()
    {
        $farmer = Farmer::firstOrCreate(
            ['user_id' => Auth::id()],
            ['farm_name' => null, 'district' => null, 'village' => null]
        );

        $needsCompletion = blank($farmer->farm_name)
            || blank($farmer->district)
            || blank($farmer->village);

        return view('farmer.index', compact('farmer', 'needsCompletion'));
    }

    public function updateDetails(Request $request)
    {
        $farmer = Farmer::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'farm_name' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'village' => 'required|string|max:255',
        ]);

        $farmer->update([
            'farm_name' => $request->farm_name,
            'district' => $request->district,
            'village' => $request->village,
        ]);

        return redirect()->route('farmer.index')->with('success', 'Your farmer profile has been updated.');
    }

    // Farmer Sales
public function sales()
{
    $farmerId = Auth::id();

    $allowedStatuses = ['confirmed', 'delivered', 'cancelled'];

    $products = Product::where('farmer_id', $farmerId)
        ->withCount(['orderItems as total_units_sold' => function ($query) use ($allowedStatuses) {
            $query->whereHas('order', function ($orderQuery) use ($allowedStatuses) {
                $orderQuery->whereIn('status', $allowedStatuses);
            });
        }])

        ->withSum(['orderItems as total_revenue' => function ($query) use ($allowedStatuses) {
            $query->whereHas('order', function ($orderQuery) use ($allowedStatuses) {
                $orderQuery->whereIn('status', $allowedStatuses);
            });
        }], 'subtotal')

        ->get();


    $sales = OrderItem::with(['product', 'order.user'])
        ->whereHas('product', function ($query) use ($farmerId) {
            $query->where('farmer_id', $farmerId);
        })

        ->whereHas('order', function ($query) use ($allowedStatuses) {
            $query->whereIn('status', $allowedStatuses);
        })

        ->orderByDesc('created_at')
        ->get();

    return view('farmer.sales', compact('products', 'sales'));
}

    // Farmer Reports
    public function reports()
    {
        $farmerId = Auth::id();

        $sales = OrderItem::with(['product', 'order.user'])
            ->whereHas('product', function ($query) use ($farmerId) {
                $query->where('farmer_id', $farmerId);
            })
            ->whereHas('order', function ($query) {
                $query->where('status', 'confirmed');
            })
            ->orderByDesc('created_at')
            ->get();

        $totalRevenue = $sales->sum('subtotal');
        $totalUnits = $sales->sum('quantity');
        $totalOrders = $sales->pluck('order_id')->unique()->count();
        $averageOrderValue = $totalOrders > 0
            ? $sales->groupBy('order_id')->map(fn ($items) => $items->sum('subtotal'))->avg()
            : 0;

        $topProducts = Product::where('farmer_id', $farmerId)
            ->withCount(['orderItems as units_sold' => function ($query) {
                $query->whereHas('order', function ($orderQuery) {
                    $orderQuery->where('status', 'confirmed');
                });
            }])
            ->withSum(['orderItems as total_revenue' => function ($query) {
                $query->whereHas('order', function ($orderQuery) {
                    $orderQuery->where('status', 'confirmed');
                });
            }], 'subtotal')
            ->orderByDesc('total_revenue')
            ->take(5)
            ->get();

        // Prepare chart data: Monthly revenue
        $monthlyRevenue = $sales->groupBy(function ($item) {
            return $item->order->created_at->format('Y-m');
        })->map(function ($group) {
            return $group->sum('subtotal');
        })->sortKeys();

        $chartLabels = $monthlyRevenue->keys()->toArray();
        $chartData = $monthlyRevenue->values()->toArray();

        return view('farmer.reports', compact('totalRevenue', 'totalOrders', 'averageOrderValue', 'totalUnits', 'sales', 'topProducts', 'chartLabels', 'chartData'));
    }

    // Create Product (Sell page)
    public function createProduct()
    {
        return view('sell');
    }

    // Store new product
    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'grade' => 'required|string',
            'price_per_kg' => 'required|numeric',
            'stock_quantity' => 'required|integer',
            'description' => 'nullable|string',
        ]);

        $farmer = Farmer::where('user_id', Auth::id())->firstOrFail();

        Product::create([
            'farmer_id' => $farmer->id,
            'name' => $request->name,
            'grade' => $request->grade,
            'price_per_kg' => $request->price_per_kg,
            'stock_quantity' => $request->stock_quantity,
            'description' => $request->description,
            'status' => 'available',
        ]);

        return redirect()->route('farmer.sales')->with('success', 'Product added successfully!');
    }
}

