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
            <h1 class="h2">Analytics & Reports</h1>

        </div>

        <!-- Overview Statistics -->
        <h3 class="mb-3">Key Metrics</h3>
        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card dashboard-card bg-dark text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0">Revenue (Total)</h5>
                                <h3 class="mb-0">K250,123</h3>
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
                                <h3 class="mb-0">5,890</h3>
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
                                <h3 class="mb-0">1,245</h3>
                                <p class="mb-0">78 new Farmers, 1,167 new Buyers</p>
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
                                <h3 class="mb-0">K42.47</h3>
                                <p class="mb-0">Stable vs. last period</p>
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
                        <h5 class="card-title">Daily Revenue Trend</h5>
                        <img src="https://via.placeholder.com/800x400/f0f0f0/6c757d?text=Daily+Revenue+Chart"
                            class="img-fluid" alt="Daily Revenue Chart">
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card dashboard-card">
                    <div class="card-body">
                        <h5 class="card-title">Order Status Distribution</h5>
                        <img src="https://via.placeholder.com/400x400/f0f0f0/6c757d?text=Order+Status+Pie+Chart"
                            class="img-fluid" alt="Order Status Pie Chart">
                    </div>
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
    </script>
</body>

</html>