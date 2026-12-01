<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Overview</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/adminstyle.css') }}">
</head>
<body>

    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-dashboard fixed-top">
        <div class="container-fluid">
            <button class="btn btn-outline-light d-lg-none me-3" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>
            <a class="navbar-brand" href="#">Admin Dashboard</a>
            <div class="ms-auto">
                <ul class="navbar-nav">
                    @include('partials.notification-dropdown')
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> {{ strtoupper(substr(explode(' ', Auth::user()->name)[0], 0, 1) . substr(explode(' ', Auth::user()->name)[1] ?? '', 0, 1)) }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
                        </ul>
                    </li>
                </ul>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column p-3" id="sidebar">
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="{{ route('admin.index') }}" class="nav-link" aria-current="page">
                    <i class="bi bi-speedometer2 me-2"></i> Overview
                </a>
            </li>
            <li>
                <a href="{{ route('admin.orders') }}" class="nav-link active">
                    <i class="bi bi-truck me-2"></i> Orders
                </a>
            </li>
            <li><a href="{{ route('admin.delivery') }}" class="nav-link">
                    <i class="bi bi-truck-front me-2"></i>
                    Delivery
                </a>
            </li>
            <li>
                <a href="{{ route('admin.products') }}" class="nav-link">
                    <i class="bi bi-shop me-2"></i> Products
                </a>
            </li>
            <li>
                <a href="{{ route('admin.users') }}" class="nav-link">
                    <i class="bi bi-people me-2"></i> Users
                </a>
            </li>
            <li>
                <a href="{{ route('admin.farmers') }}" class="nav-link">
                <i class="bi bi-person-fill me-2"></i> Farmers
                </a>
            </li>
            <li>
                <a href="{{ route('admin.reports') }}" class="nav-link">
                    <i class="bi bi-journal-text me-2"></i> Reports/Analytics
                </a>
            </li>
        </ul>
    </div>


     <div class="main-content" id="mainContent">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Orders Management</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
          
        </div>
    </div>

    <!-- Pending/In Progress Orders Section -->
    <h3 class="mb-3">In Progress/Pending Orders</h3>
    <div class="card shadow-sm mb-5">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom-borderless table-hover mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Order ID</th>
                            <th scope="col">Customer</th>
                            <th scope="col">Farmer</th>
                            <th scope="col">Total</th>
                            <th scope="col">Order Date</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders->whereIn('status', ['pending', 'confirmed', 'cancelled']) as $order)
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->user?->name ?? 'N/A' }}</td>
                                <td>{{ $order->orderItems->pluck('product.farmer.name')->filter()->unique()->join(', ') ?: 'N/A' }}</td>
                                <td>K{{ number_format($order->total_amount, 2) }}</td>
                                <td>{{ $order->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <form action="{{ route('orders.updateStatus', $order) }}" method="POST" class="d-flex gap-2">
                                        @csrf
                                        <select name="status" class="form-select form-select-sm" required>
                                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                            <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No active orders found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Completed Orders Section -->
    <h3 class="mb-3">Completed Orders</h3>
    <div class="card shadow-sm mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom-borderless table-hover mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Order ID</th>
                            <th scope="col">Customer</th>
                            <th scope="col">Farmer</th>
                            <th scope="col">Total</th>
                            <th scope="col">Order Date</th>
                            <th scope="col">Completion Date</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders->where('status', 'delivered') as $order)
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->user?->name ?? 'N/A' }}</td>
                                <td>{{ $order->orderItems->pluck('product.farmer.name')->filter()->unique()->join(', ') ?: 'N/A' }}</td>
                                <td>K{{ number_format($order->total_amount, 2) }}</td>
                                <td>{{ $order->created_at->format('Y-m-d') }}</td>
                                <td>{{ optional($order->updated_at)->format('Y-m-d') ?? $order->created_at->format('Y-m-d') }}</td>
                                <td><span class="badge bg-success">Delivered</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">No completed orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

       
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        // Sidebar toggle functionality
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
            if (document.getElementById('sidebar').classList.contains('active')) {
                document.getElementById('mainContent').style.marginLeft = '250px';
            } else {
                document.getElementById('mainContent').style.marginLeft = '0';
            }
        });
    </script>
</body>
</html>