<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Agri-Potato Marketplace</title>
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
        .login-container {
            width: 100%;
            max-width: 400px; 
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
        .form-floating input {
            border-radius: 0.25rem; 
        }
        .form-floating:first-of-type input {
            border-bottom-left-radius: 0;
            border-bottom-right-radius: 0;
        }
        .form-floating:last-of-type input {
            border-top-left-radius: 0;
            border-top-right-radius: 0;
            margin-bottom: 1.5rem; 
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

    <div class="login-container">
        <a href="#" class="brand-logo">Agri-Potato Marketplace</a>
        <h1 class="h3 mb-4 text-center">Sign In</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            @if ($errors->any())
                <div class="alert alert-danger mb-3">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="form-floating mb-3">
                <input type="email" name="email" class="form-control" id="floatingInput" placeholder="name@example.com" value="{{ old('email') }}" required autofocus>
                <label for="floatingInput">Email address</label>
                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-floating">
                <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password" required>
                <label for="floatingPassword">Password</label>
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="rememberMe">
                    <label class="form-check-label" for="rememberMe">
                        Remember me
                    </label>
                </div>
                <a href="#" class="text-muted small">Forgot Password?</a>
            </div>

            <button class="w-100 btn btn-lg btn-primary mb-3" type="submit">Sign In</button>
            <p class="text-center text-muted">Don't have an account? <a href="{{ route('register') }}">Sign Up</a></p>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>