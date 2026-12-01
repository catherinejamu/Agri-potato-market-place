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
        <h1 class="mb-4">My Orders</h1>

        <div class="card shadow-sm mb-4">
            <div class="card-body p-0"> 
                <div class="table-responsive">
                    <table class="table table-custom-borderless align-middle text-nowrap mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="ps-4">Order ID</th>
                                <th scope="col">Date</th>
                                <th scope="col">Total</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-center">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td class="ps-4">{{ $order->order_number }}</td>
                                <td>{{ $order->created_at->format('Y-m-d') }}</td>
                                <td>K{{ number_format($order->total_amount, 2) }}</td>
                                <td>
                                    @if($order->status === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif($order->status === 'processing')
                                        <span class="badge bg-info text-dark">Processing</span>
                                    @elseif($order->status === 'shipped')
                                        <span class="badge bg-primary">Shipped</span>
                                    @elseif($order->status === 'delivered')
                                        <span class="badge bg-success">Delivered</span>
                                    @elseif($order->status === 'cancelled')
                                        <span class="badge bg-danger">Cancelled</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-info"
                                            data-bs-toggle="modal"
                                            data-bs-target="#orderModal{{ $order->id }}">
                                        View
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    No orders yet. <a href="{{ route('buy') }}">Start shopping</a>!
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @foreach($orders as $order)
            <div class="modal fade" id="orderModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div>
                                <h5 class="modal-title mb-0">{{ $order->order_number }}</h5>
                                <small class="text-muted">{{ $order->created_at->format('Y-m-d H:i') }}</small>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Total:</strong> K{{ number_format($order->total_amount, 2) }}
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <strong>Status:</strong>
                                    @if($order->status === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif($order->status === 'processing')
                                        <span class="badge bg-info text-dark">Processing</span>
                                    @elseif($order->status === 'shipped')
                                        <span class="badge bg-primary">Shipped</span>
                                    @elseif($order->status === 'delivered')
                                        <span class="badge bg-success">Delivered</span>
                                    @elseif($order->status === 'cancelled')
                                        <span class="badge bg-danger">Cancelled</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="mb-3">
                                <strong>Delivery Address:</strong><br>
                                {{ $order->delivery_address }}
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Qty</th>
                                            <th>Price</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->orderItems as $item)
                                            <tr>
                                                <td>{{ $item->product->name ?? 'Product' }}</td>
                                                <td>{{ $item->quantity }}</td>
                                                <td>K{{ number_format($item->price, 2) }}</td>
                                                <td>K{{ number_format($item->subtotal, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>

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