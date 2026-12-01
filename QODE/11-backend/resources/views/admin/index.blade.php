<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Overview</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/adminstyle.css') }}">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light navbar-dashboard fixed-top">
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
                            <i class="bi bi-person-circle"></i> {{ strtoupper(substr(explode(' ',
                            Auth::user()->name)[0], 0, 1) . substr(explode(' ', Auth::user()->name)[1] ?? '', 0, 1)) }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                            </li>
                        </ul>
                    </li>
                </ul>



                </li>

                </ul>
            </div>

        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column p-3" id="sidebar">

        <ul class="nav nav-pills flex-column mb-auto">

            <li class="nav-item">
                <a href="{{ route('admin.index') }}" class="nav-link active">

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
            <li><a href="{{ route('admin.delivery') }}" class="nav-link">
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

    <!-- Main Content -->
    <div class="main-content" id="mainContent">

        <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Overview</h1>
        </div>

        <!-- Metrics -->
        <div class="row g-4 mb-4">

            <div class="col-xl-3 col-md-6">
                <div class="card dashboard-card bg-dark text-white h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <h5>Total Revenue</h5>
                                <h3>K{{ number_format($totalRevenue, 2) }}</h3>
                            </div>

                            <i class="bi bi-currency-dollar card-icon"></i>

                        </div>

                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card dashboard-card bg-dark text-white h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <h5>New Orders</h5>
                                <h3>{{ $newOrders }}</h3>
                            </div>

                            <i class="bi bi-cart-plus card-icon"></i>

                        </div>

                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card dashboard-card bg-dark text-white h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <h5>Active Users</h5>
                                <h3>{{ $activeUsers }}</h3>
                            </div>

                            <i class="bi bi-people-fill card-icon"></i>

                        </div>

                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card dashboard-card bg-dark text-white h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <h5>Pending Orders</h5>
                                <h3>{{ $pendingOrders }}</h3>
                            </div>

                            <i class="bi bi-hourglass-split card-icon"></i>

                        </div>

                    </div>
                </div>
            </div>

        </div>

        <!-- Charts -->
        <div class="row g-4 mb-4">

            <!-- Doughnut Chart -->
            <div class="col-lg-6">

                <div class="card dashboard-card h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <div>
                                <h5 class="card-title">
                                    Orders Section
                                </h5>

                                <p class="text-muted mb-0">
                                    Order status breakdown
                                </p>
                            </div>

                            <i class="bi bi-graph-up-arrow card-icon"></i>

                        </div>

                        <div style="height:300px;">
                            <canvas id="orderStatusChart"></canvas>
                        </div>

                    </div>

                </div>

            </div>

            <!-- Revenue Analytics -->
            <div class="col-lg-6">

                <div class="card dashboard-card h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <div>
                                <h5 class="card-title">
                                    Revenue Analytics
                                </h5>

                                <p class="text-muted mb-0">
                                    Revenue performance
                                </p>
                            </div>

                            <i class="bi bi-currency-dollar card-icon"></i>

                        </div>

                        <div class="row g-3">

                            <div class="col-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <p class="small text-muted mb-1">
                                            Today's Revenue
                                        </p>

                                        <h4>
                                            K{{ number_format($todayRevenue, 2) }}
                                        </h4>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <p class="small text-muted mb-1">
                                            This Week
                                        </p>

                                        <h4>
                                            K{{ number_format($weekRevenue, 2) }}
                                        </h4>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <p class="small text-muted mb-1">
                                            Monthly Revenue
                                        </p>

                                        <h4>
                                            K{{ number_format($monthlyRevenue, 2) }}
                                        </h4>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <p class="small text-muted mb-1">
                                            Revenue Growth %
                                        </p>

                                        <h4>
                                            {{ $revenueGrowth }}%
                                        </h4>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="mt-4">

                            <p class="mb-1 text-muted">
                                Trend
                            </p>

                            <div class="progress" style="height:12px;">

                                <div class="progress-bar bg-success" role="progressbar"
                                    style="width: {{ min(max($revenueGrowth, 0), 100) }}%;">

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        // Sidebar Toggle
        const toggleBtn = document.getElementById('sidebarToggle');

        if (toggleBtn) {

            toggleBtn.addEventListener('click', function () {

                document.getElementById('sidebar').classList.toggle('active');

                if (document.getElementById('sidebar').classList.contains('active')) {

                    document.getElementById('mainContent').style.marginLeft = '250px';

                } else {

                    document.getElementById('mainContent').style.marginLeft = '0';

                }

            });

        }

        // Chart
        const orderStatusCtx = document
            .getElementById('orderStatusChart')
            .getContext('2d');

        const orderStatusData = @json($orderStatusCounts -> toArray());

        const orderStatusLabels = Object.keys(orderStatusData)
            .map(status =>
                status.charAt(0).toUpperCase() + status.slice(1)
            );

        const orderStatusValues = Object.values(orderStatusData);

        new Chart(orderStatusCtx, {

            type: 'doughnut',

            data: {

                labels: orderStatusLabels,

                datasets: [{

                    data: orderStatusValues,

                    backgroundColor: [
                        '#ffc107',
                        '#0dcaf0',
                        '#198754',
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

                        position: 'bottom'

                    }

                }

            }

        });

    </script>

</body>

</html>