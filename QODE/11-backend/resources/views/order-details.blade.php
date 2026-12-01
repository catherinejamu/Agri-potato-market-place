<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Order Details</h2>
            <p class="mb-0 text-muted">{{ $order->order_number }}</p>
        </div>
        <a href="{{ route('myorders') }}" class="btn btn-outline-secondary">Back to Orders</a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <strong>Order Date:</strong><br>
                    {{ $order->created_at->format('Y-m-d H:i') }}
                </div>
                <div class="col-md-4">
                    <strong>Status:</strong><br>
                    <span class="badge bg-success">{{ ucfirst($order->status) }}</span>
                </div>
                <div class="col-md-4">
                    <strong>Payment Status:</strong><br>
                    <span class="badge bg-info text-dark">{{ ucfirst($order->payment_status) }}</span>
                </div>
            </div>
            <div class="mb-3">
                <strong>Delivery Address:</strong><br>
                {{ $order->delivery_address }}
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">Items</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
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
            <div class="text-end mt-3">
                <h5>Total: K{{ number_format($order->total_amount, 2) }}</h5>
            </div>
        </div>
    </div>
</div>
</body>
</html>
