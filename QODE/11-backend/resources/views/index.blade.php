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
    <!-- Hero Section -->
    <header class="hero-section">
        <div class="container">
            <h1>Your Direct Connection to Fresh Farm Potatoes</h1>
            <a href="#" class="btn btn-light btn-lg me-3">Explore Listings</a>
            <a href="#" class="btn btn-outline-light btn-lg">Start Selling</a>
        </div>
    </header>

    <!-- How It Works Section (Features) -->
    <section class="feature-section text-center">
        <div class="container">
            <h2 class="mb-5">How Agri-Potato Works</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 p-4">
                        <div class="card-body">
                            <span class="feature-icon-wrapper"><i class="bi bi-person-fill-up"></i></span> 
                            <h3 class="card-title mt-3 text-primary-green">Farmers Deliver</h3>
                            <p class="card-text">Farmers supply their quality potato harvests directly to our organization for streamlined distribution.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 p-4">
                        <div class="card-body">
                            <span class="feature-icon-wrapper"><i class="bi bi-shop"></i></span> 
                            <h3 class="card-title mt-3 text-primary-green">Organization Manages Sales</h3>
                            <p class="card-text">We handle all sales, order management, and customer relations, making it easy for buyers.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 p-4">
                        <div class="card-body">
                            <span class="feature-icon-wrapper"><i class="bi bi-truck"></i></span> 
                            <h3 class="card-title mt-3 text-primary-green">Delivery to Buyers</h3>
                            <p class="card-text">Effortless delivery of fresh potatoes straight to our buyers, ensuring quality and convenience.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

   
    <section class="feature-section py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <img src="{{ asset('images/cover2.png') }}" class="img-fluid rounded-3" alt="Basket of fresh potatoes">
                </div>
                <div class="col-md-6">
                    <h2 class="mb-4">Why Choose Agri-Potato Marketpalce?</h2>
                    <ul class="list-unstyled">
                        <li class="d-flex align-items-start mb-3">
                            <span class="text-primary-green me-3" style="font-size: 1.5rem;"><i class="bi bi-check-circle-fill"></i></span> 
                            <div>
                                <h5 class="fw-bold">Unbeatable Freshness</h5>
                                <p class="mb-0">Get potatoes directly from the farm, ensuring peak freshness and quality.</p>
                            </div>
                        </li>
                        <li class="d-flex align-items-start mb-3">
                            <span class="text-primary-green me-3" style="font-size: 1.5rem;"><i class="bi bi-people-fill"></i></span> 
                            <div>
                                <h5 class="fw-bold">Support Local Farmers</h5>
                                <p class="mb-0">Empower local communities and ensure fair prices for hard-working farmers.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>