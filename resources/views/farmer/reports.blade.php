<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Overview</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/farmerstyle.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-dashboard fixed-top">
        <div class="container-fluid">
            <button class="btn btn-outline-light d-lg-none me-3" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>
            <a class="navbar-brand" href="#">Farmer Dashboard</a>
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
                <a href="{{ route('farmer.index') }}" class="nav-link" aria-current="page">
                    <i class="bi bi-speedometer2 me-2"></i> Overview
                </a>
            </li>
            <li>
                <a href="{{ route('farmer.sales') }}" class="nav-link">
                    <i class="bi bi-currency-dollar me-2"></i> Sales
                </a>
            </li>
            <li>
                <a href="{{ route('farmer.reports') }}" class="nav-link active">
                    <i class="bi bi-journal-text me-2"></i> Reports/Analytics
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content" id="mainContent">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">My Sales Performance</h1>
        </div>

        <!-- Sales Overview Metrics -->
        <h3 class="mb-3">Overview</h3>
        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card dashboard-card bg-dark text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0">Total Revenue</h5>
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
                                <h5 class="mb-0">Total Orders</h5>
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
                                <h5 class="mb-0">Average Order Value</h5>
                                <h3 class="mb-0">K{{ number_format($averageOrderValue, 2) }}</h3>
                            </div>
                            <i class="bi bi-currency-exchange card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card dashboard-card bg-dark text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0">Products Sold (Units)</h5>
                                <h3 class="mb-0">{{ $totalUnits }}</h3>
                            </div>
                            <i class="bi bi-boxes card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sales Trends Charts -->
        <h3 class="mb-3 mt-4">Sales Trends</h3>
        <div class="row g-4 mb-4">
            <div class="col-lg-12">
                <div class="card dashboard-card">
                    <div class="card-body">
                        <h5 class="card-title">Revenue by Month</h5>
                        <canvas id="revenueChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title mb-4">Top Products by Revenue</h5>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Product</th>
                                <th scope="col">Units Sold</th>
                                <th scope="col">Revenue</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $product)
                                <tr>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->units_sold ?? 0 }}</td>
                                    <td>K{{ number_format($product->total_revenue ?? 0, 2) }}</td>
                                    <td>{{ ucfirst($product->status) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No confirmed sales found yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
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
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('revenueChart').getContext('2d');
            const revenueChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        label: 'Revenue (K)',
                        data: @json($chartData),
                        borderColor: 'rgba(75, 192, 192, 1)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
</body>

</html>