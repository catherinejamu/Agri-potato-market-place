<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function driverDashboard()
    {
        $driver = auth()->user();

        if (!$driver || !$driver->isDriver()) {
            abort(403);
        }

        $vehicles = $driver->assignedVehicles()->get();
        $assignments = $driver->deliveryAssignments()
            ->with(['order.user', 'vehicle'])
            ->orderBy('assigned_at', 'desc')
            ->get();

        return view('driver.dashboard', compact('driver', 'vehicles', 'assignments'));
    }
}
