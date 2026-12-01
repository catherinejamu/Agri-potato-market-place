<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header text-center">
                    <h4>Complete Payment</h4>
                </div>

                <div class="card-body text-center">

                    <p><strong>Amount:</strong> MWK {{ $subtotal ?? 0 }}</p>

                    <form method="POST" action="{{ route('checkout.process') }}">
                        @csrf

                        <button type="submit" class="btn btn-success btn-lg mt-3">
                            Pay Now
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>