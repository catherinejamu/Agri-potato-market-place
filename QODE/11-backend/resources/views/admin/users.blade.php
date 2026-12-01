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
                <a href="{{ route('admin.users') }}" class="nav-link active">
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
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Users Management</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                    data-bs-target="#addAdminModal">
                    <i class="bi bi-person-plus me-1"></i> Add New Admin
                </button>
            </div>
        </div>

        <!-- Buyers Table -->
        <h3 class="mb-3 mt-4">Buyers (Customers)</h3>
        <div class="card shadow-sm mb-5">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom-borderless table-hover mb-0">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Registered Date</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($buyers as $buyer)
                            <tr>
                                <td>#{{ strtoupper('BUY-' . str_pad($buyer->id, 3, '0', STR_PAD_LEFT)) }}</td>
                                <td>{{ $buyer->name }}</td>
                                <td>{{ $buyer->email }}</td>
                                <td>{{ $buyer->created_at->format('Y-m-d') }}</td>
                                <td>
                                    @if($buyer->status === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($buyer->status === 'suspended')
                                        <span class="badge bg-warning text-dark">Suspended</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($buyer->status) }}</span>
                                    @endif
                                </td>
                                <td>

                                    @if($buyer->status === 'active')
                                        <button class="btn btn-sm btn-outline-danger" title="Suspend"><i
                                                class="bi bi-person-x"></i></button>
                                    @else
                                        <button class="btn btn-sm btn-outline-success" title="Activate"><i
                                                class="bi bi-person-check"></i></button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No buyers found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- farmers Table -->
        <h3 class="mb-3 mt-4">Farmers</h3>
        <div class="card shadow-sm mb-5">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom-borderless table-hover mb-0">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Registered Date</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($farmers as $farmer)
                            <tr>
                                <td>#{{ strtoupper('FARMER-' . str_pad($farmer->id, 3, '0', STR_PAD_LEFT)) }}</td>
                                <td>{{ $farmer->name }}</td>
                                <td>{{ $farmer->email }}</td>
                                <td>{{ $farmer->created_at->format('Y-m-d') }}</td>
                                <td>
                                    @if($farmer->status === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($farmer->status === 'suspended')
                                        <span class="badge bg-warning text-dark">Suspended</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($farmer->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($farmer->status === 'active')
                                        <button class="btn btn-sm btn-outline-danger" title="Suspend"><i
                                                class="bi bi-person-x"></i></button>
                                    @else
                                        <button class="btn btn-sm btn-outline-success" title="Activate"><i
                                                class="bi bi-person-check"></i></button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No buyers found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Admins Table -->
        <h3 class="mb-3 mt-4">Administrators</h3>
        <div class="card shadow-sm mb-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom-borderless table-hover mb-0">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Created Date</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($admins as $admin)
                            <tr>
                                <td>#{{ strtoupper('ADM-' . str_pad($admin->id, 3, '0', STR_PAD_LEFT)) }}</td>
                                <td>{{ $admin->name }}</td>
                                <td>{{ $admin->email }}</td>
                                <td>{{ $admin->created_at->format('Y-m-d') }}</td>
                                <td>
                                    @if($admin->status === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($admin->status === 'suspended')
                                        <span class="badge bg-warning text-dark">Suspended</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($admin->status ?? 'active') }}</span>
                                    @endif
                                </td>
                                <td>
                                    
                                    @if($admin->id !== Auth::id())
                                    <button class="btn btn-sm btn-outline-danger" title="Remove"><i
                                            class="bi bi-person-x"></i></button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No administrators found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Add New Admin Modal -->
        <div class="modal fade" id="addAdminModal" tabindex="-1" aria-labelledby="addAdminModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title" id="addAdminModalLabel">Add New Administrator</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form action="{{ route('users.store') }}" method="POST" id="addAdminForm">
                        @csrf
                        <div class="modal-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            
                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <div class="mb-3">
                                <label for="adminName" class="form-label">Full Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                    id="adminName" name="name" placeholder="e.g., Jane Doe" required>
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="adminEmail" class="form-label">Email Address</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                    id="adminEmail" name="email" placeholder="e.g., jane.doe@agripotato.com" required>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="adminPassword" class="form-label">Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                    id="adminPassword" name="password" required>
                                <div class="form-text">Minimum 6 characters required.</div>
                                @error('password')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="adminRole" class="form-label">User Type</label>
                                <select class="form-select @error('role') is-invalid @enderror" 
                                    id="adminRole" name="role" required>
                                    <option selected disabled value="">Select role...</option>
                                    <option value="admin">Administrator</option>
                                    <option value="customer">Customer</option>
                                    <option value="farmer">Farmer</option>
                                </select>
                                @error('role')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="adminStatus" class="form-label">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                    id="adminStatus" name="status" required>
                                    <option selected disabled value="">Select status...</option>
                                    <option value="active">Active</option>
                                    <option value="suspended">Suspended</option>
                                </select>
                                @error('status')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Add User</button>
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
    </script>
</body>

</html>