<?php

namespace App\Http\Controllers;

use App\Models\DeliveryAssignment;
use App\Models\Order;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function index()
    {
        $totalRevenue = Order::where('status', 'delivered')->sum('total_amount');
        $newOrders = Order::where('created_at', '>=', now()->subDays(7))->count();
        $activeUsers = User::where('status', 'active')->count();
        $pendingOrders = Order::where('status', 'pending')->count();

        $orderStatusCounts = Order::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $todayRevenue = Order::where('status', 'delivered')
            ->whereDate('created_at', now())
            ->sum('total_amount');

        $weekRevenue = Order::where('status', 'delivered')
            ->whereBetween('created_at', [now()->startOfWeek(), now()])
            ->sum('total_amount');

        $monthlyRevenue = Order::where('status', 'delivered')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');

        $previousMonthRevenue = Order::where('status', 'delivered')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('total_amount');

        $revenueGrowth = $previousMonthRevenue > 0
            ? round((($monthlyRevenue - $previousMonthRevenue) / $previousMonthRevenue) * 100, 1)
            : ($monthlyRevenue > 0 ? 100 : 0);

        return view('admin.index', compact(
            'totalRevenue',
            'newOrders',
            'activeUsers',
            'pendingOrders',
            'orderStatusCounts',
            'todayRevenue',
            'weekRevenue',
            'monthlyRevenue',
            'revenueGrowth'
        ));
    }

    // Admin Dashboard - View all users
    public function users()
    {
        $buyers = User::where('role', 'customer')->orderBy('created_at', 'desc')->get();
        $farmers = User::where('role', 'farmer')->orderBy('created_at', 'desc')->get();
        $admins = User::where('role', 'admin')->orderBy('created_at', 'desc')->get();
        return view('admin.users', compact('buyers', 'farmers', 'admins'));
    }

    // Admin - View farmers
    public function farmers()
    {
        $farmers = User::with('farmer')
            ->where('role', 'farmer')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin.farmers', compact('farmers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|string',
            'status' => 'required|string',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $request->status,
        ]);

        return back()->with('success', 'User added successfully!');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'status' => 'required|string',
            'farm_name' => 'nullable|string|max:150',
            'district' => 'nullable|string|max:100',
            'village' => 'nullable|string|max:100',
        ]);

        // Update user details
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'status' => $request->status,
        ]);

        // Update farmer details if user is a farmer
        if ($user->role === 'farmer') {
            if ($user->farmer) {
                $user->farmer->update([
                    'farm_name' => $request->farm_name,
                    'district' => $request->district,
                    'village' => $request->village,
                ]);
            } else {
                $user->farmer()->create([
                    'farm_name' => $request->farm_name,
                    'district' => $request->district,
                    'village' => $request->village,
                ]);
            }
        }

        return back()->with('success', 'Farmer updated successfully!');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'User removed successfully!');
    }

    public function suspendFarmer(User $user)
    {
        $user->update(['status' => 'suspended']);
        return back()->with('success', 'Farmer suspended successfully!');
    }

    public function deliveryOverview()
    {
        $drivers = User::where('role', 'driver')->get();
        $vehicles = Vehicle::with('driver')->get();
        $orders = Order::where('status', '!=', 'cancelled')
            ->with('deliveryAssignment.driver', 'deliveryAssignment.vehicle')
            ->get();
        $assignments = DeliveryAssignment::with(['order', 'driver', 'vehicle'])
            ->orderBy('assigned_at', 'desc')
            ->get();

        return view('admin.delivery', compact('drivers', 'vehicles', 'orders', 'assignments'));
    }

    public function storeVehicle(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'plate_number' => 'required|string|unique:vehicles,plate_number',
            'vehicle_type' => 'required|string',
            'driver_id' => 'nullable|exists:users,id',
            'status' => 'required|string',
        ]);

        Vehicle::create($request->only('name', 'plate_number', 'vehicle_type', 'driver_id', 'status'));

        return back()->with('success', 'Vehicle added successfully!');
    }

    public function storeAssignment(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'driver_id' => 'required|exists:users,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'notes' => 'nullable|string',
        ]);

        DeliveryAssignment::updateOrCreate(
            ['order_id' => $request->order_id],
            [
                'driver_id' => $request->driver_id,
                'vehicle_id' => $request->vehicle_id,
                'status' => 'assigned',
                'assigned_at' => now(),
                'notes' => $request->notes,
            ]
        );

        return back()->with('success', 'Delivery assignment saved successfully!');
    }

    public function updateAssignmentStatus(Request $request, DeliveryAssignment $assignment)
    {
        $request->validate([
            'status' => 'required|in:assigned,in_transit,delivered',
        ]);

        if (auth()->user()->isDriver() && $assignment->driver_id !== auth()->id()) {
            abort(403);
        }

        $assignment->update([
            'status' => $request->status,
            'delivered_at' => $request->status === 'delivered' ? now() : null,
        ]);

        if ($assignment->order) {
            $assignment->order->update([
                'status' => $request->status === 'delivered' ? 'delivered' : 'confirmed'
            ]);
        }

        return back()->with('success', 'Delivery status updated successfully!');
    }
}
