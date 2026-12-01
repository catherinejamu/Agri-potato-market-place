<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Agri-Potato Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Open+Sans:wght@400&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #e9ecef; 
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        h1, h2, h3 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
        }
        .signup-container {
            width: 100%;
            max-width: 500px; 
            padding: 2.5rem; 
            background-color: #fff;
            border-radius: 0.75rem; 
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1); 
        }
        .brand-logo {
            margin-bottom: 2rem;
            display: block;
            text-align: center;
            font-size: 2.5rem;
            color: #28a745;
            text-decoration: none;
            font-weight: 700;
        }
        .form-control {
            border-radius: 0.25rem; 
        }
        .btn-primary {
            background-color: #28a745;
            border-color: #28a745;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
        }
        .btn-primary:hover {
            background-color: #218838;
            border-color: #218838;
        }
        .text-muted a {
            color: #28a745;
            text-decoration: none;
        }
        .text-muted a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="signup-container">
        <a href="#" class="brand-logo">Agri-Potato</a>
        <h1 class="h3 mb-4 text-center">Create Your Account</h1>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            @if ($errors->any())
                <div class="alert alert-danger mb-3">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" id="name" placeholder="John Doe" value="{{ old('name') }}" required autofocus>
                @error('name')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" id="email" placeholder="name@example.com" value="{{ old('email') }}" required>
                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="password" required>
                <div class="form-text">Password must be at least 8 characters long.</div>
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" required>
            </div>

            <div class="mb-4">
                <label class="form-label d-block mb-2">I am a:</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="role" id="userTypeBuyer" value="customer" {{ old('role', 'customer') === 'customer' ? 'checked' : '' }}>
                    <label class="form-check-label" for="userTypeBuyer">
                        Customer
                    </label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="role" id="userTypeFarmer" value="farmer" {{ old('role') === 'farmer' ? 'checked' : '' }}>
                    <label class="form-check-label" for="userTypeFarmer">
                        Farmer
                    </label>
                </div>
            </div>

            <button class="w-100 btn btn-lg btn-primary mb-3" type="submit">Sign Up</button>
            <p class="text-center text-muted">Already have an account? <a href="{{ route('login') }}">Sign In</a></p>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>