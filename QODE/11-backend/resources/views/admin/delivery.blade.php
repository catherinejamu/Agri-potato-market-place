<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Delivery Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/adminstyle.css') }}">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-dashboard fixed-top">
    <div class="container-fluid">
        <button class="btn btn-outline-light d-lg-none me-3" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>
        <a class="navbar-brand" href="#">Admin Dashboard</a>
    </div>
</nav>



<div class="sidebar d-flex flex-column p-3" id="sidebar">

        <ul class="nav nav-pills flex-column mb-auto">

            <li class="nav-item">
                <a href="{{ route('admin.index') }}" class="nav-link">

                    <i class="bi bi-speedometer2 me-2"></i>
                    Overview

                </a>
            </li>

            <li>
                <a href="{{ route('admin.orders') }}" class="nav-link">
                    <i class="bi bi-truck me-2"></i>
                    Orders
                </a>
            </li>
            <li><a href="{{ route('admin.delivery') }}" class="nav-link active">
                    <i class="bi bi-truck-front me-2"></i>
                    Delivery
                </a>
            </li>
            <li>
                <a href="{{ route('admin.products') }}" class="nav-link">
                    <i class="bi bi-shop me-2"></i>
                    Products
                </a>
            </li>

            <li>
                <a href="{{ route('admin.users') }}" class="nav-link">
                    <i class="bi bi-people me-2"></i>
                    Users
                </a>
            </li>

            <li>
                <a href="{{ route('admin.farmers') }}" class="nav-link">
                    <i class="bi bi-person-fill me-2"></i>
                    Farmers
                </a>
            </li>

            <li>
                <a href="{{ route('admin.reports') }}" class="nav-link">
                    <i class="bi bi-journal-text me-2"></i>
                    Reports/Analytics
                </a>
            </li>

        </ul>

    </div>

<div class="main-content" id="mainContent">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Delivery Management</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-end gap-2 mb-4">
        <button type="button" class="btn btn-outline-dark bg-dark text-white" data-bs-toggle="modal" data-bs-target="#assignDeliveryModal">
            <i class="bi bi-truck-front me-1"></i> Assign Delivery
        </button>
        <button type="button" class="btn btn-outline-dark bg-dark text-white" data-bs-toggle="modal" data-bs-target="#addVehicleModal">
            <i class="bi bi-truck me-1"></i> Add Vehicle
        </button>
        <button type="button" class="btn btn-outline-dark bg-dark text-white" data-bs-toggle="modal" data-bs-target="#addDriverModal">
            <i class="bi bi-person-plus me-1"></i> Add Driver
        </button>
    </div>

    <div class="modal fade" id="assignDeliveryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Assign Driver & Vehicle to Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('admin.delivery.assignments.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Order</label>
                            <select name="order_id" class="form-select" required>
                                <option value="">-- Select Order --</option>
                                @foreach($orders as $order)
                                    <option value="{{ $order->id }}">{{ $order->order_number }} - {{ $order->user->name ?? 'Customer' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Driver</label>
                            <select name="driver_id" class="form-select" required>
                                <option value="">-- Select Driver --</option>
                                @foreach($drivers as $driver)
                                    <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Vehicle</label>
                            <select name="vehicle_id" class="form-select" required>
                                <option value="">-- Select Vehicle --</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}">{{ $vehicle->name }} ({{ $vehicle->plate_number }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Assign Delivery</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addVehicleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Vehicle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('admin.delivery.vehicles.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Vehicle Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Plate Number</label>
                            <input type="text" name="plate_number" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Vehicle Type</label>
                            <input type="text" name="vehicle_type" class="form-control" placeholder="Truck" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Assigned Driver</label>
                            <select name="driver_id" class="form-select">
                                <option value="">-- Select Driver --</option>
                                @foreach($drivers as $driver)
                                    <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="available">Available</option>
                                <option value="in_use">In Use</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Vehicle</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addDriverModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Driver</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('users.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <input type="hidden" name="role" value="driver">
                        <input type="hidden" name="status" value="active">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Driver</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                    <tr>
                        <th>Order</th>
                        <th>Driver</th>
                        <th>Vehicle</th>
                        <th>Status</th>
                        <th>Assigned At</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($assignments as $assignment)
                        <tr>
                            <td>{{ $assignment->order->order_number ?? 'N/A' }}</td>
                            <td>{{ $assignment->driver->name ?? 'N/A' }}</td>
                            <td>{{ $assignment->vehicle->name ?? 'N/A' }}</td>
                            <td>{{ ucfirst($assignment->status) }}</td>
                            <td>{{ optional($assignment->assigned_at)->format('Y-m-d H:i') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('sidebarToggle')?.addEventListener('click', function () {
        document.getElementById('sidebar').classList.toggle('active');
        document.getElementById('mainContent').style.marginLeft = document.getElementById('sidebar').classList.contains('active') ? '250px' : '0';
    });
</script>
</body>
</html>
