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

    <div class="container my-5">
        <h1 class="text-center mb-5">About Agri-Potato Marketplace</h1>

        <div class="row align-items-center mb-5">
            <div class="col-md-6 order-md-2">
                <img src="{{ asset('images/cover2.png') }}" class="about-image" alt="Farmers harvesting potatoes">
            </div>
            <div class="col-md-6 order-md-1 mt-4 mt-md-0">
                <h2 class="text-primary-green mb-3">Our Mission</h2>
                <p class="lead">At Agri-Potato Marketplace, our mission is simple: to cultivate a direct, transparent, and fair trade connection between passionate potato farmers and eager buyers.</p>
                <p>We believe in empowering local agriculture, ensuring farmers receive fair compensation for their hard work, and providing consumers with the freshest, highest-quality potatoes directly from the field to their tables.</p>
            </div>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-md-6">
                <img src="{{ asset('images/cover.png') }}" class="about-image" alt="Community connection">
            </div>
            <div class="col-md-6 mt-4 mt-md-0">
                <h2 class="text-primary-green mb-3">What We Offer</h2>
                <p>We provide an intuitive online platform that makes it easy for:</p>
                <ul>
                    <li><strong>Farmers</strong> to list their diverse potato varieties, set their own prices, and connect with a broader market.</li>
                    <li><strong>Buyers</strong> to discover unique potato types, support sustainable farming practices, and enjoy unparalleled freshness.</li>
                </ul>
                <p>Every transaction on Agri-Potato Marketplace helps foster a sustainable food system and strengthens local economies.</p>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-md-6 order-md-2">
                <img src="{{ asset('images/cover2.png') }}" class="about-image" alt="Sustainable farming practices">
            </div>
            <div class="col-md-6 order-md-1 mt-4 mt-md-0">
                <h2 class="text-primary-green mb-3">Our Values</h2>
                <p>Our work is guided by core values:</p>
                <ul>
                    <li><strong>Sustainability:</strong> Promoting eco-friendly farming and reducing food miles.</li>
                    <li><strong>Fairness:</strong> Ensuring equitable pricing and opportunities for all our partners.</li>
                    <li><strong>Quality:</strong> Connecting you with potatoes that meet the highest standards of taste and freshness.</li>
                    <li><strong>Community:</strong> Building a strong network of farmers and consumers who value good food.</li>
                </ul>
                <p>Join us in reshaping the future of potato trade!</p>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="buy.html" class="btn btn-primary btn-lg me-3">Explore Listings</a>
            <a href="sell.html" class="btn btn-outline-success btn-lg">Start Selling</a>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>