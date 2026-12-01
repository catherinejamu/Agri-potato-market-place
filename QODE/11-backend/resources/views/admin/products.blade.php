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
                <a href="{{ route('admin.products') }}" class="nav-link active">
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

        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Products Management</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                    data-bs-target="#addProductModal">
                    <i class="bi bi-plus-lg me-1"></i> Add New Product
                </button>
            </div>
        </div>

        <!-- Products List Section -->
        <h3 class="mb-3">All Products</h3>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4 mb-4">
        
            @forelse($products as $product)
            <div class="col">
                <div class="card product-card">
                    <img src="{{ $product->image }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <div>
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text mb-1">By {{ $product->farmer->name ?? 'Unknown Farmer' }}</p>
                            <p class="card-text mb-2">Stock: {{ $product->stock_quantity }} units</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="price">K{{ number_format($product->price_per_kg, 2) }}</span>
                                <span class="badge 
                                    @if($product->status === 'available') bg-success
                                    @elseif($product->status === 'out_of_stock' || $product->status === 'outofstock') bg-warning text-dark
                                    @elseif($product->status === 'delisted') bg-secondary
                                    @else bg-secondary
                                    @endif
                                    status-badge">{{ ucfirst(str_replace('_', ' ', $product->status)) }}</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-sm btn-outline-info edit-product-btn" title="Edit"
                                data-bs-toggle="modal" data-bs-target="#editProductModal"
                                data-product-id="{{ $product->id }}"
                                data-product-name="{{ $product->name }}"
                                data-product-description="{{ $product->description }}"
                                data-product-farmer="{{ $product->farmer_id }}"
                                data-product-price="{{ $product->price_per_kg }}"
                                data-product-stock="{{ $product->stock_quantity }}"
                                data-product-grade="{{ $product->grade }}"
                                data-product-status="{{ $product->status }}"
                                data-product-image="{{ $product->image }}"
                            ><i class="bi bi-pencil"></i></button>
                            <form action="{{ route('products.admin.delist', $product->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delist">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-info">No products found. <a href="#addProductModal" data-bs-toggle="modal">Add one now!</a></div>
            </div>
            @endforelse

        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Add New Product Modal -->
        <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form action="{{ route('products.admin.store') }}" method="POST" enctype="multipart/form-data" id="addProductForm">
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
                                <label for="productName" class="form-label">Product Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                    id="productName" name="name" placeholder="e.g., Russet Potatoes (5kg)" required>
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="productDescription" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                    id="productDescription" name="description" rows="3"
                                    placeholder="Briefly describe the product, its origin, and qualities."></textarea>
                                @error('description')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="farmerSelect" class="form-label">Select Farmer</label>
                                    <select class="form-select @error('farmer_id') is-invalid @enderror" 
                                        id="farmerSelect" name="farmer_id" required>
                                        <option selected disabled value="">Choose a farmer...</option>
                                        @foreach($farmers as $farmer)
                                            <option value="{{ $farmer->id }}">{{ $farmer->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('farmer_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="productPrice" class="form-label">Price per KG (K)</label>
                                    <input type="number" class="form-control @error('price_per_kg') is-invalid @enderror" 
                                        id="productPrice" name="price_per_kg" step="0.01" min="0" placeholder="0.00" required>
                                    @error('price_per_kg')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="productStock" class="form-label">Stock Quantity (KG)</label>
                                    <input type="number" class="form-control @error('stock_quantity') is-invalid @enderror" 
                                        id="productStock" name="stock_quantity" min="0" required>
                                    @error('stock_quantity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="productGrade" class="form-label">Grade</label>
                                    <input type="text" class="form-control @error('grade') is-invalid @enderror" 
                                        id="productGrade" name="grade" placeholder="e.g., A, B, C">
                                    @error('grade')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="productStatus" class="form-label">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                    id="productStatus" name="status" required>
                                    <option selected disabled value="">Select status...</option>
                                    <option value="available">Available</option>
                                    <option value="out_of_stock">Out of Stock</option>
                                    <option value="delisted">Delisted</option>
                                </select>
                                @error('status')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="productImage" class="form-label">Product Image</label>
                                <input class="form-control @error('image') is-invalid @enderror" 
                                    type="file" id="productImage" name="image" accept="image/*" required>
                                <div class="form-text">Upload an image file. The system will store it in public storage and save its URL.</div>
                                @error('image')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Product Modal -->
        <div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title" id="editProductModalLabel">Edit Product</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" enctype="multipart/form-data" id="editProductForm">
                        @csrf
                        @method('PATCH')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="editProductName" class="form-label">Product Name</label>
                                <input type="text" class="form-control" id="editProductName" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="editProductDescription" class="form-label">Description</label>
                                <textarea class="form-control" id="editProductDescription" name="description" rows="3"></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="editFarmerSelect" class="form-label">Select Farmer</label>
                                    <select class="form-select" id="editFarmerSelect" name="farmer_id" required>
                                        <option selected disabled value="">Choose a farmer...</option>
                                        @foreach($farmers as $farmer)
                                            <option value="{{ $farmer->id }}">{{ $farmer->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="editProductPrice" class="form-label">Price per KG (K)</label>
                                    <input type="number" class="form-control" id="editProductPrice" name="price_per_kg" step="0.01" min="0" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="editProductStock" class="form-label">Stock Quantity (KG)</label>
                                    <input type="number" class="form-control" id="editProductStock" name="stock_quantity" min="0" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="editProductGrade" class="form-label">Grade</label>
                                    <input type="text" class="form-control" id="editProductGrade" name="grade" placeholder="e.g., A, B, C">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="editProductStatus" class="form-label">Status</label>
                                <select class="form-select" id="editProductStatus" name="status" required>
                                    <option selected disabled value="">Select status...</option>
                                    <option value="available">Available</option>
                                    <option value="out_of_stock">Out of Stock</option>
                                    <option value="delisted">Delisted</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="editProductImage" class="form-label">Product Image</label>
                                <input class="form-control" type="file" id="editProductImage" name="image" accept="image/*">
                                <div class="form-text">Leave blank to keep the current image.</div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Update Product</button>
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

        document.querySelectorAll('.edit-product-btn').forEach(function(button) {
            button.addEventListener('click', function () {
                var productId = this.dataset.productId;
                var editForm = document.getElementById('editProductForm');
                editForm.action = '/admin/products/' + productId;
                document.getElementById('editProductName').value = this.dataset.productName || '';
                document.getElementById('editProductDescription').value = this.dataset.productDescription || '';
                document.getElementById('editFarmerSelect').value = this.dataset.productFarmer || '';
                document.getElementById('editProductPrice').value = this.dataset.productPrice || '';
                document.getElementById('editProductStock').value = this.dataset.productStock || '';
                document.getElementById('editProductGrade').value = this.dataset.productGrade || '';
                var statusValue = this.dataset.productStatus || '';
                if (statusValue === 'outofstock') {
                    statusValue = 'out_of_stock';
                }
                document.getElementById('editProductStatus').value = statusValue;
            });
        });
    </script>
</body>

</html>