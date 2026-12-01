<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agri-Potato Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <style>
        /* Cart Page UI Improvements */
        .cart-item-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #e9ecef;
        }
        
        .product-info {
            padding-left: 15px;
        }
        
        .product-info .product-name {
            font-weight: 700;
            color: var(--dark-green);
            font-size: 1rem;
            margin-bottom: 2px;
        }
        
        .product-info .product-farmer {
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .product-info .product-farmer i {
            color: var(--primary-green);
        }
        
        /* Quantity Input Styling */
        .quantity-wrapper {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .quantity-wrapper .btn-qty {
            width: 28px;
            height: 28px;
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
        
        .quantity-wrapper .btn-qty:hover {
            background: var(--primary-green);
            color: white;
            border-color: var(--primary-green);
        }
        
        .quantity-wrapper .cart-quantity {
            width: 50px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 4px 0;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .quantity-wrapper .cart-quantity:focus {
            outline: none;
            border-color: var(--primary-green);
            box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.2);
        }
        
        /* Table Styling */
        .cart-table thead th {
            background: var(--light-green);
            color: var(--dark-green);
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            border-bottom: 2px solid var(--primary-green);
            padding: 12px 15px;
        }
        
        .cart-table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid #e9ecef;
        }
        
        .cart-table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .cart-table tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        .cart-price {
            font-weight: 600;
            color: var(--dark-green);
        }
        
        .cart-subtotal {
            font-weight: 700;
            color: var(--primary-green);
        }
        
        .btn-remove {
            color: #dc3545;
            border: 1px solid #dc3545;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .btn-remove:hover {
            background: #dc3545;
            color: white;
        }
        
        /* Empty cart */
        .empty-cart {
            padding: 50px 20px;
            text-align: center;
        }
        
        .empty-cart i {
            font-size: 4rem;
            color: #dee2e6;
            margin-bottom: 20px;
        }
        
        .empty-cart h4 {
            color: var(--dark-green);
        }
        
        /* Summary card */
        .summary-card {
            background: var(--white);
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            padding: 25px;
        }
        
        .summary-card .summary-title {
            font-weight: 700;
            color: var(--dark-green);
            border-bottom: 2px solid var(--primary-green);
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .summary-item:last-of-type {
            border-bottom: none;
        }
        
        .summary-item .label {
            color: #6c757d;
        }
        
        .summary-item .value {
            font-weight: 600;
        }
        
        .summary-total {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-green);
            padding-top: 15px;
            border-top: 2px solid var(--primary-green);
            margin-top: 15px;
        }
        
        @media (max-width: 768px) {
            .cart-item-img {
                width: 50px;
                height: 50px;
            }
            
            .quantity-wrapper .cart-quantity {
                width: 40px;
            }
            
            .cart-table thead th {
                font-size: 0.8rem;
            }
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
                    <a class="nav-link active" href="{{ route('home') }}">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('buy') }}">Buy Potatoes</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('sell') }}">Sell Potatoes</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('aboutus') }}">About Us</a>
                </li>

                @auth
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('cart') }}">
                        <i class="bi bi-cart"></i> Cart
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

    <div class="container my-5">
        <h1 class="mb-4">Your Shopping Cart</h1>

        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table cart-table mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Product</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Total</th>
                                        <th scope="col"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($cartItems as $item)
                                    <tr data-product-id="{{ $item['product']->id }}">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset($item['product']->image) }}" 
                                                     class="cart-item-img" 
                                                     alt="{{ $item['product']->name }}"
                                                     onerror="this.src='{{ asset('images/default-potato.jpg') }}'">
                                                <div class="product-info">
                                                    <div class="product-name">{{ $item['product']->name ?? $item['product']->variety }}</div>
                                                    <div class="product-farmer">
                                                        <i class="bi bi-person"></i> {{ $item['product']->farmer->name ?? 'Unknown Farmer' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="cart-price" data-price="{{ $item['product']->price_per_kg }}">
                                            K{{ number_format($item['product']->price_per_kg, 2) }}
                                        </td>
                                        <td>
                                            <form action="{{ route('cart.update') }}" method="POST" class="cart-update-form">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                                <div class="quantity-wrapper">
                                                    <button type="button" class="btn-qty qty-decrease">-</button>
                                                    <input type="number" 
                                                           min="1" 
                                                           max="{{ $item['product']->stock_quantity }}" 
                                                           name="quantity" 
                                                           value="{{ $item['quantity'] }}" 
                                                           class="cart-quantity" 
                                                           aria-label="Quantity" 
                                                           required>
                                                    <button type="button" class="btn-qty qty-increase">+</button>
                                                </div>
                                            </form>
                                        </td>
                                        <td class="cart-subtotal">K{{ number_format($item['subtotal'], 2) }}</td>
                                        <td>
                                            <form action="{{ route('cart.remove') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                                <button type="submit" class="btn-remove">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5">
                                            <div class="empty-cart">
                                                <i class="bi bi-cart-x"></i>
                                                <h4>Your cart is empty</h4>
                                                <p class="text-muted">Browse products to add items to your cart.</p>
                                                <a href="{{ route('buy') }}" class="btn btn-primary mt-3">
                                                    <i class="bi bi-shop"></i> Browse Products
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-3 border-top">
                            <a href="{{ route('buy') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="summary-card">
                    <h5 class="summary-title">Cart Summary</h5>
                    
                    <div class="summary-item">
                        <span class="label">Subtotal</span>
                        <span class="value" id="subtotalDisplay">K{{ number_format($cartTotal, 2) }}</span>
                    </div>
                    <div class="summary-item">
                        <span class="label">Items</span>
                        <span class="value" id="itemCount">{{ $cartItems->count() ?? 0 }}</span>
                    </div>
                    
                    <div class="summary-total d-flex justify-content-between">
                        <span>Order Total</span>
                        <span id="cartTotal">K{{ number_format($cartTotal, 2) }}</span>
                    </div>
                    
                    <a href="{{ route('checkout') }}" class="btn btn-primary btn-lg w-100 mt-3">
                        <i class="bi bi-credit-card"></i> Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    </div>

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
                        <li><a href="#">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary">
            <p class="mb-0">&copy; 2026 Agri-Potato Marketplace. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        function updateTotals() {
            let total = 0;
            let itemCount = 0;
            
            document.querySelectorAll('tr[data-product-id]').forEach(row => {
                const price = parseFloat(row.querySelector('.cart-price').dataset.price || '0');
                const quantityInput = row.querySelector('.cart-quantity');
                const quantity = Number(quantityInput.value) || 0;
                const subtotal = price * quantity;
                
                row.querySelector('.cart-subtotal').textContent = 'K' + subtotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                total += subtotal;
                itemCount += quantity;
            });
            
            document.getElementById('cartTotal').textContent = 'K' + total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            document.getElementById('subtotalDisplay').textContent = 'K' + total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            document.getElementById('itemCount').textContent = itemCount;
        }

        let updateTimers = new Map();

        document.querySelectorAll('.qty-decrease').forEach(button => {
            button.addEventListener('click', () => {
                const input = button.closest('.quantity-wrapper').querySelector('.cart-quantity');
                if (Number(input.value) > 1) {
                    input.stepDown();
                    input.dispatchEvent(new Event('input'));
                }
            });
        });

        document.querySelectorAll('.qty-increase').forEach(button => {
            button.addEventListener('click', () => {
                const input = button.closest('.quantity-wrapper').querySelector('.cart-quantity');
                const max = Number(input.max || '999');
                if (Number(input.value) < max) {
                    input.stepUp();
                    input.dispatchEvent(new Event('input'));
                }
            });
        });

        document.querySelectorAll('.cart-quantity').forEach(input => {
            input.addEventListener('input', () => {
                const max = Number(input.max || '999');
                if (Number(input.value) < 1) {
                    input.value = 1;
                }
                if (Number(input.value) > max) {
                    input.value = max;
                }

                const form = input.closest('.cart-update-form');
                const productId = form.querySelector('input[name="product_id"]').value;

                if (updateTimers.has(productId)) {
                    clearTimeout(updateTimers.get(productId));
                }

                updateTotals();

                updateTimers.set(productId, setTimeout(() => {
                    form.submit();
                }, 600));
            });
        });

        updateTotals();
    </script>
</body>
</html>