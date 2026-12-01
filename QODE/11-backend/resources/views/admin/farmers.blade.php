<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Overview</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap"
        rel="stylesheet">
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
                <a href="{{ route('admin.farmers') }}" class="nav-link active">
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


        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Farmers Management</h1>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Farmers List Table -->
        <h3 class="mb-3">Registered Farmers</h3>
        <div class="card shadow-sm mb-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom-borderless table-hover mb-0">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Phone</th>
                                <th scope="col">Address</th>
                                <th scope="col">Farm Name</th>
                                <th scope="col">District</th>
                                <th scope="col">Village</th>
                                <th scope="col">Registered Date</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($farmers as $farmer)
                            <tr>
                                <td>#FARM-{{ str_pad($farmer->id, 3, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $farmer->name }}</td>
                                <td>{{ $farmer->email }}</td>
                                <td>{{ $farmer->phone ?? 'N/A' }}</td>
                                <td>{{ $farmer->address ?? 'N/A' }}</td>
                                <td>{{ $farmer->farmer->farm_name ?? 'N/A' }}</td>
                                <td>{{ $farmer->farmer->district ?? 'N/A' }}</td>
                                <td>{{ $farmer->farmer->village ?? 'N/A' }}</td>
                                <td>{{ $farmer->created_at->format('Y-m-d') }}</td>
                                <td>
                                    @if($farmer->status === 'active' || $farmer->status === 'Active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($farmer->status === 'pending' || $farmer->status === 'Pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($farmer->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-info me-1" title="View/Edit" data-bs-toggle="modal" data-bs-target="#editFarmerModal"
                                        data-farmer-id="{{ $farmer->id }}"
                                        data-farmer-name="{{ $farmer->name }}"
                                        data-farmer-email="{{ $farmer->email }}"
                                        data-farmer-phone="{{ $farmer->phone }}"
                                        data-farmer-address="{{ $farmer->address }}"
                                        data-farmer-status="{{ $farmer->status }}"
                                        data-farm-name="{{ $farmer->farmer->farm_name ?? '' }}"
                                        data-farm-district="{{ $farmer->farmer->district ?? '' }}"
                                        data-farm-village="{{ $farmer->farmer->village ?? '' }}"
                                    ><i class="bi bi-pencil-square"></i></button>
                                    <form action="{{ route('users.suspend', $farmer->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Suspend" onclick="return confirm('Suspend this farmer?')"><i class="bi bi-person-x"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="11" class="text-center text-muted">No farmers found</td>
                            </tr>
                            @endforelse
                    </table>
                </div>
            </div>
        </div>

        <!-- Edit Farmer Modal -->
        <div class="modal fade" id="editFarmerModal" tabindex="-1" aria-labelledby="editFarmerModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title" id="editFarmerModalLabel">Edit Farmer Details</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" id="editFarmerForm">
                        @csrf
                        @method('PATCH')
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="editFarmerName" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="editFarmerName" name="name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="editFarmerEmail" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="editFarmerEmail" name="email" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="editFarmerPhone" class="form-label">Phone</label>
                                    <input type="tel" class="form-control" id="editFarmerPhone" name="phone">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="editFarmerStatus" class="form-label">Status</label>
                                    <select class="form-select" id="editFarmerStatus" name="status" required>
                                        <option value="active">Active</option>
                                        <option value="pending">Pending</option>
                                        <option value="suspended">Suspended</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="editFarmerAddress" class="form-label">Address</label>
                                <textarea class="form-control" id="editFarmerAddress" name="address" rows="2"></textarea>
                            </div>
                            <hr>
                            <h6 class="mb-3">Farm Details</h6>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="editFarmName" class="form-label">Farm Name</label>
                                    <input type="text" class="form-control" id="editFarmName" name="farm_name">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="editFarmDistrict" class="form-label">District</label>
                                    <input type="text" class="form-control" id="editFarmDistrict" name="district">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="editFarmVillage" class="form-label">Village</label>
                                    <input type="text" class="form-control" id="editFarmVillage" name="village">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Update Farmer</button>
                        </div>
                    </form>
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

        // Edit farmer modal population
        document.querySelectorAll('[data-bs-target="#editFarmerModal"]').forEach(function(button) {
            button.addEventListener('click', function() {
                var farmerId = this.dataset.farmerId;
                var editForm = document.getElementById('editFarmerForm');
                editForm.action = '/admin/farmers/' + farmerId;
                document.getElementById('editFarmerName').value = this.dataset.farmerName || '';
                document.getElementById('editFarmerEmail').value = this.dataset.farmerEmail || '';
                document.getElementById('editFarmerPhone').value = this.dataset.farmerPhone || '';
                document.getElementById('editFarmerAddress').value = this.dataset.farmerAddress || '';
                document.getElementById('editFarmerStatus').value = this.dataset.farmerStatus || '';
                document.getElementById('editFarmName').value = this.dataset.farmName || '';
                document.getElementById('editFarmDistrict').value = this.dataset.farmDistrict || '';
                document.getElementById('editFarmVillage').value = this.dataset.farmVillage || '';
            });
        });
    </script>
</body>

</html>