<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Dashboard</title>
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
        <a class="navbar-brand" href="#">Driver Dashboard</a>
        <div class="ms-auto">
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="#"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </div>
    </div>
</nav>

<div class="sidebar d-flex flex-column p-3" id="sidebar">
    <ul class="nav nav-pills flex-column mb-auto">
        <li>
            <a href="{{ route('driver.dashboard') }}" class="nav-link active">
                <i class="bi bi-speedometer2 me-2"></i>Overview
            </a>
        </li>
    </ul>
</div>

<div class="main-content" id="mainContent">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Driver Dashboard</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4 mb-4">
       

        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Delivery Assignments</h5>
                    @if($assignments->isEmpty())
                        <p class="text-muted mb-0">No orders assigned yet.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Vehicle</th>
                                    <th>Status</th>
                                    <th>Update</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($assignments as $assignment)
                                    <tr>
                                        <td>{{ $assignment->order->order_number ?? 'N/A' }}</td>
                                        <td>{{ $assignment->vehicle->name ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-success">{{ ucfirst($assignment->status) }}</span>
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('driver.delivery.updateStatus', $assignment) }}" class="d-flex gap-2">
                                                @csrf
                                                <select name="status" class="form-select form-select-sm">
                                                    <option value="assigned" {{ $assignment->status === 'assigned' ? 'selected' : '' }}>Assigned</option>
                                                    <option value="in_transit" {{ $assignment->status === 'in_transit' ? 'selected' : '' }}>In Transit</option>
                                                    <option value="delivered" {{ $assignment->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                                </select>
                                                <button class="btn btn-sm btn-primary">Update</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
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
