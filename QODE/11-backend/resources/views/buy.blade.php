<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Agri-Potato Marketplace - Buy Potatoes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <style>
        /* Additional styles for quantity input and cart */
        .quantity-input-group {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 10px;
        }
        
        .quantity-input-group .btn-quantity {
            width: 32px;
            height: 32px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            border: 1px solid #ddd;
            background: #f8f9fa;
            color: #333;
            font-weight: 700;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        .quantity-input-group .btn-quantity:hover {
            background: var(--primary-green);
            color: white;
            border-color: var(--primary-green);
        }
        
        .quantity-input-group .quantity-input {
            width: 60px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 5px 0;
            font-weight: 600;
        }
        
        .quantity-input-group .quantity-input:focus {
            outline: none;
            border-color: var(--primary-green);
            box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.2);
        }
        
        .btn-add-to-cart {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            background-color: var(--primary-green);
            border: none;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-add-to-cart:hover {
            background-color: var(--dark-green);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
            color: white;
        }
        
        .btn-add-to-cart:active {
            transform: scale(0.95);
        }
        
        .btn-add-to-cart:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        /* Cart count styling - keep it green */
        #cart-count {
            display: inline-block;
            background-color: var(--primary-green);
            color: white;
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 0.75rem;
            font-weight: 700;
            margin-right: 5px;
            min-width: 20px;
            text-align: center;
            line-height: 1.5;
        }
        
        /* Ensure cart link doesn't turn blue */
        .navbar-nav .nav-link .bi-cart {
            color: var(--text-color);
            transition: color 0.3s ease;
        }
        
        .navbar-nav .nav-link:hover .bi-cart {
            color: var(--primary-green);
        }
        
        .navbar-nav .nav-link .badge {
            background-color: var(--primary-green) !important;
        }
        
        /* Product card improvements */
        .product-card .card-body {
            padding: 20px;
        }
        
        .product-card .card-text {
            margin-bottom: 8px;
        }
        
        .product-card .card-text strong {
            color: var(--primary-green);
        }
        
        /* Toast notification */
        #cartToast {
            background-color: var(--primary-green) !important;
        }
        
        #cartToast .toast-body {
            color: white;
        }
        
        /* Error toast */
        #errorToast {
            background-color: #dc3545 !important;
        }
        
        #errorToast .toast-body {
            color: white;
        }
        
        /* Alert messages */
        .alert-success {
            background-color: var(--light-green);
            border-color: var(--primary-green);
            color: var(--dark-green);
        }
        
        .alert-danger {
            background-color: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Agri-Potato MarketPlace</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('buy') }}">Buy Potatoes</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('sell') }}">Sell Potatoes</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('aboutus') }}">About Us</a>
                    </li>

                    @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cart') }}" id="cartLink">
                            <i class="bi bi-cart"></i> Cart
                            @if($cartCount > 0)
                                <span id="cart-count">{{ $cartCount }}</span>
                            @endif
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('myorders') }}">My Orders</a>
                    </li>
                    @endauth
                </ul>

                {{-- Right Side --}}
                @guest
                    <div class="d-flex">
                        <a href="{{ route('login') }}" class="btn btn-outline-success me-2">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Sign Up</a>
                    </div>
                @endguest

                @auth
                    <ul class="navbar-nav">
                        @include('partials.notification-dropdown')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#"
                                id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">

                                <i class="bi bi-person-circle"></i>

                                {{ strtoupper(
                                    substr(explode(' ', Auth::user()->name)[0], 0, 1) .
                                    substr(explode(' ', Auth::user()->name)[1] ?? '', 0, 1)
                                ) }}

                            </a>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        Profile
                                    </a>
                                </li>

                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    <form id="logout-form"
                                        action="{{ route('logout') }}"
                                        method="POST"
                                        style="display:none;">
                                        @csrf
                                    </form>

                                    <a class="dropdown-item"
                                        href="{{ route('logout') }}"
                                        onclick="event.preventDefault();
                                        document.getElementById('logout-form').submit();">

                                        Logout
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                @endauth

            </div>
        </div>
    </nav>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Toast Notification -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
        <div id="cartToast" class="toast align-items-center text-white border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi bi-check-circle-fill me-2"></i>Product added to cart successfully!
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
        <div id="errorToast" class="toast align-items-center text-white border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi bi-exclamation-circle-fill me-2"></i><span id="errorMessage">Error adding product</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <section class="filter-section">
        <div class="container">
            <form method="GET" action="{{ route('buy') }}" id="filterForm">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="searchInput" class="form-label">Search Potatoes</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="searchInput" name="search"
                                placeholder="Search by name or farmer..." value="{{ request('search') }}">
                            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label for="priceMin" class="form-label">Min Price (MWK)</label>
                        <input type="number" class="form-control" id="priceMin" name="price_min" min="0" step="0.01" value="{{ request('price_min') }}">
                    </div>
                    <div class="col-md-2">
                        <label for="priceMax" class="form-label">Max Price (MWK)</label>
                        <input type="number" class="form-control" id="priceMax" name="price_max" min="0" step="0.01" value="{{ request('price_max') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="farmerFilter" class="form-label">Filter by Farmer</label>
                        <select class="form-select" id="farmerFilter" name="farmer_id">
                            <option value="">All Farmers</option>
                            @foreach($farmers as $farmer)
                                <option value="{{ $farmer->id }}" {{ request('farmer_id') == $farmer->id ? 'selected' : '' }}>{{ $farmer->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-secondary w-100">Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <section class="py-5 main-content-section">
        <div class="container">
            <div class="row">
                @forelse($products as $product)
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="card h-100 product-card">
                        <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                        <div class="card-body">
                            <h3 class="card-title">{{ $product->name }}</h3>
                            <p class="card-text">Available: <strong>{{ $product->stock_quantity }} kg</strong></p>
                            <p class="card-text">Price: <strong>MWK {{ number_format($product->price_per_kg, 2) }} / kg</strong></p>
                            <p class="card-text">Farmer: <strong>{{ $product->farmer->name }}</strong></p>
                            
                            <form action="{{ route('cart.add') }}" method="POST" class="cart-form">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                
                                <!-- Quantity Input with +/- Buttons -->
                                <div class="quantity-input-group">
                                    <button type="button" class="btn-quantity" onclick="adjustQuantity(this, -1)">−</button>
                                    <input type="number" name="quantity" class="quantity-input" 
                                           min="1" max="{{ $product->stock_quantity }}" value="1" required>
                                    <button type="button" class="btn-quantity" onclick="adjustQuantity(this, 1)">+</button>
                                    <span style="font-size:0.8rem; color:#666; margin-left:5px;">kg</span>
                                </div>
                                
                                <!-- Add to Cart Button -->
                                <button type="submit" class="btn-add-to-cart">
                                    <i class="bi bi-cart-plus"></i> Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <h4>No products available at the moment.</h4>
                        <p>Please check back later.</p>
                    </div>
                </div>
                @endforelse
            </div>
            
            <!-- Pagination -->
            @if(isset($products) && method_exists($products, 'links'))
            <div class="d-flex justify-content-center mt-4">
                {{ $products->links() }}
            </div>
            @endif
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <h5 class="text-white">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Home</a></li>
                        <li><a href="#">Buy Potatoes</a></li>
                        <li><a href="#">Sell Potatoes</a></li>
                    </ul>
                </div>
                <div class="col-md-6 mb-3">
                    <h5 class="text-white">Support</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">FAQs</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary">
            <p class="mb-0">&copy; 2026 Agri-Potato Marketplace. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    
    <script>
        // Function to adjust quantity with +/- buttons
        function adjustQuantity(button, change) {
            const input = button.closest('.quantity-input-group').querySelector('.quantity-input');
            let value = parseInt(input.value) || 1;
            const max = parseInt(input.max) || 999;
            
            value += change;
            
            if (value < 1) value = 1;
            if (value > max) value = max;
            
            input.value = value;
            
            // Trigger change event for any listeners
            input.dispatchEvent(new Event('change'));
        }

        document.addEventListener('DOMContentLoaded', function () {
            // Search and filter functionality
            const searchInput = document.getElementById('searchInput');
            const farmerFilter = document.getElementById('farmerFilter');
            const priceMin = document.getElementById('priceMin');
            const priceMax = document.getElementById('priceMax');
            const productCards = document.querySelectorAll('.product-card');

            function applyFilters() {
                const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
                const selectedFarmer = farmerFilter ? farmerFilter.value : '';
                const minPrice = priceMin ? parseFloat(priceMin.value) || 0 : 0;
                const maxPrice = priceMax ? parseFloat(priceMax.value) || Infinity : Infinity;

                productCards.forEach(card => {
                    const titleElement = card.querySelector('.card-title');
                    const priceElement = card.querySelector('.card-text:nth-of-type(1)'); // Price per kg
                    const farmerElement = card.querySelector('.card-text:nth-of-type(2)'); // Farmer

                    const title = titleElement ? titleElement.textContent.toLowerCase() : '';
                    const farmer = farmerElement ? farmerElement.textContent.toLowerCase() : '';
                    const priceText = priceElement ? priceElement.textContent : '';
                    const priceMatch = priceText.match(/MWK ([\d,]+\.?\d*)/);
                    const price = priceMatch ? parseFloat(priceMatch[1].replace(',', '')) : 0;

                    const matchesSearch = !searchInput || title.includes(searchTerm) || farmer.includes(searchTerm);
                    const matchesFarmer = !farmerFilter || selectedFarmer === '' || farmer.includes(selectedFarmer.toLowerCase());
                    const matchesPrice = price >= minPrice && price <= maxPrice;

                    if (matchesSearch && matchesFarmer && matchesPrice) {
                        card.closest('.col-md-4').style.display = '';
                    } else {
                        card.closest('.col-md-4').style.display = 'none';
                    }
                });
            }

            if (searchInput) searchInput.addEventListener('keyup', applyFilters);
            if (farmerFilter) farmerFilter.addEventListener('change', applyFilters);
            if (priceMin) priceMin.addEventListener('input', applyFilters);
            if (priceMax) priceMax.addEventListener('input', applyFilters);

            // Cart AJAX functionality
            const cartForms = document.querySelectorAll('.cart-form');
            
            cartForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(this);
                    const submitButton = this.querySelector('.btn-add-to-cart');
                    const originalText = submitButton.innerHTML;
                    const quantityInput = this.querySelector('.quantity-input');
                    
                    // Validate quantity
                    const quantity = parseInt(quantityInput.value) || 0;
                    const maxQuantity = parseInt(quantityInput.max) || 0;
                    
                    if (quantity < 1) {
                        showErrorToast('Please enter a valid quantity (minimum 1 kg)');
                        return;
                    }
                    
                    if (quantity > maxQuantity) {
                        showErrorToast(`Only ${maxQuantity} kg available in stock`);
                        return;
                    }
                    
                    // Show loading state
                    submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';
                    submitButton.disabled = true;

                    fetch('{{ route("cart.add") }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || formData.get('_token')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Show success toast
                            showSuccessToast();
                            
                            // Update cart count
                            if (data.cart_count !== undefined) {
                                updateCartCount(data.cart_count);
                            }
                            
                            // Optional: Update the available stock display
                            if (data.remaining_stock !== undefined) {
                                const stockText = form.closest('.card-body').querySelector('.card-text strong');
                                if (stockText && stockText.textContent.includes('kg')) {
                                    stockText.textContent = data.remaining_stock + ' kg';
                                    quantityInput.max = data.remaining_stock;
                                }
                            }
                        } else {
                            showErrorToast(data.message || 'Error adding product to cart');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showErrorToast('An error occurred. Please try again.');
                    })
                    .finally(() => {
                        // Reset button state
                        submitButton.innerHTML = originalText;
                        submitButton.disabled = false;
                    });
                });
            });

            // Toast notification functions
            function showSuccessToast() {
                const toastElement = document.getElementById('cartToast');
                const toast = new bootstrap.Toast(toastElement, { delay: 3000 });
                toast.show();
            }

            function showErrorToast(message) {
                const toastElement = document.getElementById('errorToast');
                const messageElement = document.getElementById('errorMessage');
                if (messageElement) {
                    messageElement.textContent = message;
                }
                const toast = new bootstrap.Toast(toastElement, { delay: 4000 });
                toast.show();
            }

            // Function to update cart count - keeping it green
            function updateCartCount(count) {
                const cartLink = document.getElementById('cartLink');
                if (!cartLink) return;
                
                // Remove existing cart count
                const existingCount = document.getElementById('cart-count');
                if (existingCount) {
                    existingCount.remove();
                }
                
                // Add new cart count if > 0
                if (count > 0) {
                    const badge = document.createElement('span');
                    badge.id = 'cart-count';
                    badge.textContent = count;
                    cartLink.appendChild(badge);
                }
            }
            
            // Validate quantity input on change
            document.querySelectorAll('.quantity-input').forEach(input => {
                input.addEventListener('change', function() {
                    let value = parseInt(this.value) || 1;
                    const max = parseInt(this.max) || 999;
                    
                    if (value < 1) {
                        this.value = 1;
                        showErrorToast('Minimum quantity is 1 kg');
                    } else if (value > max) {
                        this.value = max;
                        showErrorToast(`Only ${max} kg available in stock`);
                    }
                });
            });
        });
    </script>
</body>

</html>