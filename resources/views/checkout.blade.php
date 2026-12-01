<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agri-Potato Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Agri-Potato MarketPlace</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Home</a>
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
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cart') }}"><i class="bi bi-cart"></i> Cart</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('myorders') }}">My Orders</a>
                    </li>
                </ul>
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
                            <li>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                    style="display: none;">
                                    @csrf
                                </form>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>




    <div class="container my-5">
        <h1 class="mb-4">Checkout</h1>

        <div class="row">

            <div class="col-lg-8">
                <!-- Shipping Address -->
                <form action="{{ route('checkout.proceed') }}" method="POST">
                    @csrf
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Shipping Address</h4>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="address" class="form-label">Delivery Address *</label>
                                    <textarea class="form-control @error('delivery_address') is-invalid @enderror"
                                        id="address" name="delivery_address" rows="3"
                                        placeholder="Enter your delivery address..."
                                        required>{{ old('delivery_address') }}</textarea>
                                    @error('delivery_address')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <hr class="my-4">
                            <div class="form-check">
                                <p class="text-muted small">Total cost doesn't include <b>shipping fees</b></p>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Options -->
<div class="card shadow-sm mb-4" style="display: none;">
    <div class="card-body">
        <h4 class="card-title mb-4">Payment Method</h4>
        <div class="my-3">
            <div class="form-check">
                <input id="mpamba" name="paymentMethod" type="radio" class="form-check-input"
                    value="mpamba" checked>
                <label class="form-check-label" for="mpamba">Mpamba</label>
            </div>
            <div class="form-check">
                <input id="airtel" name="paymentMethod" type="radio" class="form-check-input"
                    value="airtel">
                <label class="form-check-label" for="airtel">Airtel Money</label>
            </div>
        </div>
        <p class="text-muted small">Note: Payment processing coming soon</p>
    </div>
</div>

                    <input type="hidden" name="total_amount" value="{{ $cartTotal }}">

                    <hr class="my-4">
                    <button class="w-100 btn btn-success btn-lg" type="submit">
                        Proceed to Payment
                    </button>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-success">Order Summary</span>
                        </h4>
                        <ul class="list-group mb-3">
                            @forelse($cartItems as $item)
                            <li class="list-group-item d-flex justify-content-between lh-sm">
                                <div class="d-flex align-items-center flex-grow-1">
                                    <div>
                                        <h6 class="my-0">{{ $item['product']->name ?? $item['product']->variety }}</h6>
                                        <small class="text-muted">Qty: {{ $item['quantity'] }} @ K{{
                                            number_format($item['product']->price_per_kg, 2) }}/kg</small>
                                    </div>
                                </div>
                                <span class="text-muted">K{{ number_format($item['subtotal'], 2) }}</span>
                            </li>
                            @empty
                            <li class="list-group-item text-center text-muted py-3">
                                No items in cart
                            </li>
                            @endforelse

                            <li class="list-group-item d-flex justify-content-between fw-bold">
                                <span>Total</span>
                                <strong>K{{ number_format($cartTotal, 2) }}</strong>
                            </li>
                        </ul>
                    </div>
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
</body>

</html>