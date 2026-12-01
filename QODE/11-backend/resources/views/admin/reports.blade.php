<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Overview</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/adminstyle.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> {{ strtoupper(substr(explode(' ', Auth::user()->name)[0], 0, 1) . substr(explode(' ', Auth::user()->name)[1] ?? '', 0, 1)) }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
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
                <a href="{{ route('admin.orders') }}" class="nav-link">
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
                <a href="{{ route('admin.reports') }}" class="nav-link active">
                    <i class="bi bi-journal-text me-2"></i> Reports/Analytics
                </a>
            </li>
        </ul>
    </div>
    <div class="main-content" id="mainContent">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <div>
                <h1 class="h2">Analytics & Reports</h1>
                <p class="text-muted mb-0">Choose a report type to view the relevant insights.</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <form method="GET" action="{{ route('admin.reports') }}" class="d-flex align-items-center gap-2 btn btn-dark mb-3">
                    <label for="reportType" class="form-label mb-0">ReportType</label>
                    <select id="reportType" name="report_type" class="form-select form-select-sm bg-dark text-white" onchange="this.form.submit()">
                        <option value="sales" @selected($reportType === 'sales')>Sales Report</option>
                        <option value="users" @selected($reportType === 'users')>Users Report</option>
                        <option value="products" @selected($reportType === 'products')>Products Report</option>
                    </select>
                </form>
                <a href="{{ route('admin.reports.exportPdf', ['report_type' => $reportType]) }}" class="btn btn-dark mb-3">
                    <i class="bi bi-file-earmark-pdf"></i> Export Reports PDF
                </a>
            </div>
        </div>

        @if($reportType === 'users')
            <h3 class="mb-3">Users Report</h3>
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card dashboard-card bg-dark text-white h-100">
                        <div class="card-body">
                            <h5 class="mb-0">Total Users</h5>
                            <h3 class="mb-0">{{ $usersReport['totalUsers'] }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card dashboard-card bg-dark text-white h-100">
                        <div class="card-body">
                            <h5 class="mb-0">Farmers</h5>
                            <h3 class="mb-0">{{ $usersReport['totalFarmers'] }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card dashboard-card bg-dark text-white h-100">
                        <div class="card-body">
                            <h5 class="mb-0">Customers</h5>
                            <h3 class="mb-0">{{ $usersReport['totalCustomers'] }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card dashboard-card bg-dark text-white h-100">
                        <div class="card-body">
                            <h5 class="mb-0">New Users This Month</h5>
                            <h3 class="mb-0">{{ $usersReport['newUsersThisMonth'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card dashboard-card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Recent Users</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($usersReport['recentUsers'] as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ ucfirst($user->role) }}</td>
                                    <td>{{ $user->created_at->format('M d, Y') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No users yet</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @elseif($reportType === 'products')
            <h3 class="mb-3">Products Report</h3>
            <div class="row g-4 mb-4">
                <div class="col-xl-4 col-md-6">
                    <div class="card dashboard-card bg-dark text-white h-100">
                        <div class="card-body">
                            <h5 class="mb-0">Total Products</h5>
                            <h3 class="mb-0">{{ $productsReport['totalProducts'] }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="card dashboard-card bg-dark text-white h-100">
                        <div class="card-body">
                            <h5 class="mb-0">Available Products</h5>
                            <h3 class="mb-0">{{ $productsReport['availableProducts'] }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="card dashboard-card bg-dark text-white h-100">
                        <div class="card-body">
                            <h5 class="mb-0">Out of Stock</h5>
                            <h3 class="mb-0">{{ $productsReport['outOfStockProducts'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-lg-6">
                    <div class="card dashboard-card">
                        <div class="card-body">
                            <h5 class="card-title">Inventory Overview</h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Stock</th>
                                            <th>Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($productsReport['inventoryProducts'] as $product)
                                        <tr>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ $product->stock_quantity }}</td>
                                            <td>K{{ number_format($product->price_per_kg, 2) }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">No products yet</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card dashboard-card">
                        <div class="card-body">
                            <h5 class="card-title">Products by Sales Volume</h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Qty Sold</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($productsReport['productSales'] as $item)
                                        <tr>
                                            <td>{{ $item->product->name ?? 'Deleted' }}</td>
                                            <td><strong>{{ $item->total_qty }} kg</strong></td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted">No sales yet</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Overview Statistics -->
            <h3 class="mb-3">Key Metrics</h3>
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card dashboard-card bg-dark text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-0">Revenue (Total)</h5>
                                    <h3 class="mb-0">K{{ number_format($totalRevenue, 2) }}</h3>
                                </div>
                                <i class="bi bi-graph-up-arrow card-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card dashboard-card bg-dark text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-0">Orders Placed</h5>
                                    <h3 class="mb-0">{{ $totalOrders }}</h3>
                                </div>
                                <i class="bi bi-cart-check card-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card dashboard-card bg-dark text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-0">New Users (MoM)</h5>
                                    <h3 class="mb-0">{{ $newUsersTotal }}</h3>
                                    <p class="mb-0">{{ $newFarmers }} Farmers, {{ $newCustomers }} Buyers</p>
                                </div>
                                <i class="bi bi-person-plus-fill card-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card dashboard-card bg-dark text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-0">Avg. Order Value</h5>
                                    <h3 class="mb-0">K{{ number_format($averageOrderValue, 2) }}</h3>
                                    <p class="mb-0">Per order</p>
                                </div>
                                <i class="bi bi-cash-stack card-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sales & Order Trends -->
            <h3 class="mb-3 mt-4">Sales & Order Trends</h3>
            <div class="row g-4 mb-4">
                <div class="col-lg-8">
                    <div class="card dashboard-card">
                        <div class="card-body">
                            <h5 class="card-title">Daily Revenue Trend (Last 30 Days)</h5>
                            <canvas id="revenueChart" ></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card dashboard-card">
                        <div class="card-body">
                            <h5 class="card-title">Order Status Distribution</h5>
                            <canvas id="statusChart" ></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <h3 class="mb-3 mt-4">Recent Orders</h3>
            <div class="card dashboard-card mb-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders as $order)
                                <tr>
                                    <td><strong>{{ $order->order_number }}</strong></td>
                                    <td>{{ $order->user->name ?? 'N/A' }}</td>
                                    <td>K{{ number_format($order->total_amount, 2) }}</td>
                                    <td>
                                        @if($order->status === 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($order->status === 'confirmed')
                                            <span class="badge bg-info">Confirmed</span>
                                        @elseif($order->status === 'delivered')
                                            <span class="badge bg-success">Delivered</span>
                                        @elseif($order->status === 'cancelled')
                                            <span class="badge bg-danger">Cancelled</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $order->created_at->format('M d, Y') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No orders yet</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <h3 class="mb-3 mt-4">Top Performers</h3>
            <div class="row g-4 mb-4">
                <div class="col-lg-6">
                    <div class="card dashboard-card">
                        <div class="card-body">
                            <h5 class="card-title">Top Products by Sales</h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Qty Sold</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($topProducts as $item)
                                        <tr>
                                            <td>{{ $item->product->name ?? 'Deleted' }}</td>
                                            <td><strong>{{ $item->total_qty }} kg</strong></td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted">No sales yet</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card dashboard-card">
                        <div class="card-body">
                            <h5 class="card-title">Top Farmers by Revenue</h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Farmer</th>
                                            <th>Sales</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($topFarmers as $farmer)
                                        <tr>
                                            <td>{{ $farmer->name ?? 'N/A' }}</td>
                                            <td><strong>K{{ number_format($farmer->total_sales ?? 0, 2) }}</strong></td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted">No data available</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script>
        // Sidebar toggle functionality
        document.getElementById('sidebarToggle').addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('active');
            if (document.getElementById('sidebar').classList.contains('active')) {
                document.getElementById('mainContent').style.marginLeft = '250px';
            } else {
                document.getElementById('mainContent').style.marginLeft = '0';
            }
        });

        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const dailyRevenueData = @json($dailyRevenue);
        
        const revenueLabels = dailyRevenueData.map(item => item.date);
        const revenueValues = dailyRevenueData.map(item => parseFloat(item.revenue) || 0);

        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: revenueLabels,
                datasets: [{
                    label: 'Daily Revenue (K)',
                    data: revenueValues,
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#28a745',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            color: '#666'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#666'
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#666'
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    }
                }
            }
        });

        // Order Status Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const ordersByStatus = @json($ordersByStatus);
        
        const statusLabels = Object.keys(ordersByStatus).map(s => s.charAt(0).toUpperCase() + s.slice(1));
        const statusValues = Object.values(ordersByStatus);

        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusValues,
                    backgroundColor: [
                        '#ffc107',
                        '#17a2b8',
                        '#28a745',
                        '#dc3545'
                    ],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#666',
                            padding: 15
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>