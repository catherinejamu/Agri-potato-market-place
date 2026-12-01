<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agri-Potato Marketplace - Sell Your Harvest</title>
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

    <!-- Hero Section for Selling Page -->
    <header class="hero-selling">
        <div class="container">
            <h1>Partner with Agri-Potato: Connect Your Harvest to Buyers</h1>
            <p>Join our network of trusted farmers. We handle the sales, delivery, and customer management, so you can focus on growing the best potatoes.</p>
            <a href="#application-form" class="btn btn-light btn-lg me-3">Start Selling Today</a>
            <a href="#how-it-works" class="btn btn-outline-light btn-lg">Learn More About Our Process</a>
        </div>
    </header>

    <!-- Benefits for Farmers Section -->
    <section class="feature-section text-center py-5">
        <div class="container">
            <h2 class="mb-5">Benefits for Our Farmers</h2>
            <div class="row justify-content-center">
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card h-100 p-4">
                        <div class="card-body">
                            <span class="feature-icon-wrapper"><i class="bi bi-cash-stack"></i></span>
                            <h3 class="card-title mt-3 text-primary-green">Guaranteed Sales</h3>
                            <p class="card-text">Secure a steady market for your produce without the hassle of individual selling.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card h-100 p-4">
                        <div class="card-body">
                            <span class="feature-icon-wrapper"><i class="bi bi-seedling"></i></span>
                            <h3 class="card-title mt-3 text-primary-green">Focus on Farming</h3>
                            <p class="card-text">We manage all logistics – from marketing and sales to delivery – freeing you to concentrate on what you do best.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card h-100 p-4">
                        <div class="card-body">
                            <span class="feature-icon-wrapper"><i class="bi bi-currency-dollar"></i></span>
                            <h3 class="card-title mt-3 text-primary-green">Fair Pricing</h3>
                            <p class="card-text">Benefit from transparent, competitive pricing that values your hard work and quality.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card h-100 p-4">
                        <div class="card-body">
                            <span class="feature-icon-wrapper"><i class="bi bi-bar-chart-line-fill"></i></span>
                            <h3 class="card-title mt-3 text-primary-green">Market Insights</h3>
                            <p class="card-text">Access your dedicated dashboard to track sales performance and understand market demand.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works: Your Selling Journey Section -->
    <section id="how-it-works" class="feature-section text-center py-5" style="background-color: var(--white);">
        <div class="container">
            <h2 class="mb-5">Your Path to Selling Success</h2>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 p-4 step-card">
                        <div class="card-body">
                            <span class="step-icon-wrapper"><i class="bi bi-file-earmark-person"></i></span>
                            <h3 class="card-title mt-3 text-primary-green">1. Apply & Get Approved</h3>
                            <p class="card-text">Submit a quick online application with details about your farm and produce. Our team will review your partnership.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 p-4 step-card">
                        <div class="card-body">
                            <span class="step-icon-wrapper"><i class="bi bi-box-seam"></i></span>
                            <h3 class="card-title mt-3 text-primary-green">2. Deliver Your Harvest</h3>
                            <p class="card-text">Once approved, arrange delivery of your fresh potatoes to our central organization hub. We ensure proper handling and storage.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 p-4 step-card">
                        <div class="card-body">
                            <span class="step-icon-wrapper"><i class="bi bi-speedometer2"></i></span>
                            <h3 class="card-title mt-3 text-primary-green">3. Track Your Sales</h3>
                            <p class="card-text">Gain access to your personalized dashboard where you can monitor your produce's sales and view payment details.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 p-4 step-card">
                        <div class="card-body">
                            <span class="step-icon-wrapper"><i class="bi bi-shop"></i></span>
                            <h3 class="card-title mt-3 text-primary-green">4. We Handle the Rest</h3>
                            <p class="card-text">Our organization markets your produce, manages orders from buyers, and ensures timely delivery and customer satisfaction.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section id="application-form" class="cta-section py-5">
        <div class="container">
            <h2 class="mb-4">Ready to Grow Your Business?</h2>
            <p class="lead mb-4">Partner with Agri-Potato today and let us help you reach more buyers efficiently and profitably.</p>
            <a href="#" class="btn btn-light btn-lg">Apply Now to Sell</a>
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