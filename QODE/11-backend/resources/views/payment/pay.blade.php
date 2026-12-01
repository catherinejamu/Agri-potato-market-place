<!DOCTYPE html>
<html>
<head>
    <title>Payment - Agri-Potato Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body style="background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">

<div style="width: 100%; max-width: 480px;">
    <div style="background: white; border-radius: 16px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12); padding: 35px 30px; border: none; position: relative; overflow: hidden;">
        
        <!-- Top accent bar -->
        <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, #4CAF50, #66BB6A, #4CAF50);"></div>

        <!-- Icon -->
        <div style="width: 70px; height: 70px; background: #E8F5E9; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 2rem; color: #4CAF50;">
            <i class="bi bi-credit-card-2-front"></i>
        </div>

        <!-- Header -->
        <h3 style="color: #388E3C; font-weight: 700; margin-bottom: 5px; text-align: center;">Complete Payment</h3>
        <p style="color: #6c757d; font-size: 0.9rem; margin-bottom: 25px; text-align: center;">Secure your order with PayChangu</p>

        <!-- Amount Box -->
        <div style="background: #F8F9FA; border-radius: 12px; padding: 15px 20px; margin-bottom: 20px; text-align: center;">
            <div style="color: #6c757d; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">Total Amount</div>
            <div style="font-size: 2.5rem; font-weight: 700; color: #388E3C;">
                <span style="font-size: 1.2rem; color: #4CAF50;">MWK</span> {{ number_format($paymentData['amount'], 2) }}
            </div>
        </div>

        <!-- Details -->
        <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0;">
            <span style="color: #6c757d; font-size: 0.9rem; font-weight: 600;">
                <i style="color: #4CAF50; margin-right: 6px;" class="bi bi-person"></i> Name
            </span>
            <span style="color: #333; font-weight: 600; font-size: 0.9rem;">{{ $paymentData['first_name'] }} {{ $paymentData['last_name'] }}</span>
        </div>
        
        <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0;">
            <span style="color: #6c757d; font-size: 0.9rem; font-weight: 600;">
                <i style="color: #4CAF50; margin-right: 6px;" class="bi bi-envelope"></i> Email
            </span>
            <span style="color: #333; font-weight: 600; font-size: 0.9rem;">{{ $paymentData['email'] }}</span>
        </div>
        
        <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: none;">
            <span style="color: #6c757d; font-size: 0.9rem; font-weight: 600;">
                <i style="color: #4CAF50; margin-right: 6px;" class="bi bi-tag"></i> Reference
            </span>
            <span style="color: #6c757d; font-weight: 400; font-size: 0.85rem;">#{{ $paymentData['tx_ref'] }}</span>
        </div>

        <!-- Payment Info -->
        <div style="background: #E8F5E9; border-radius: 10px; padding: 12px 16px; margin: 20px 0; display: flex; align-items: center; gap: 10px; border-left: 3px solid #4CAF50;">
            <i style="color: #4CAF50; font-size: 1.2rem;" class="bi bi-shield-lock"></i>
            <p style="color: #2d6a4f; font-size: 0.85rem; margin: 0;">
                <strong>Secure Payment</strong> • Pay with Mobile Money (Mpamba, Airtel Money)
            </p>
        </div>

        <!-- REQUIRED -->
        <div id="wrapper"></div>

        <!-- Pay Button -->
        <button class="btn btn-success mt-3" onclick="makePayment()" style="width: 100%; padding: 12px; font-size: 1rem; font-weight: 600; border-radius: 10px; background: #4CAF50; border: none; color: white; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px;">
            <i class="bi bi-lock"></i> Pay Now
        </button>

        <!-- Security Badge -->
        <div style="text-align: center; margin-top: 15px; color: #6c757d; font-size: 0.8rem;">
            <i style="color: #4CAF50; margin-right: 5px;" class="bi bi-shield-check"></i> Your payment is secure and encrypted
        </div>

    </div>
</div>

<!-- IMPORTANT ORDER -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://in.paychangu.com/js/popup.js"></script>

<script>
function makePayment() {

    const data = {
        public_key: "{{ config('services.paychangu.public_key', env('PAYCHANGU_PUBLIC_KEY')) }}",
        tx_ref: "{{ $paymentData['tx_ref'] }}",
        amount: {{ $paymentData['amount'] }},
        currency: "MWK",
        return_url: "{{ route('payment.success', ['tx_ref' => $paymentData['tx_ref']]) }}",
        callback_url: "http://127.0.0.1/payment/callback.php",

        customer: {
            email: "{{ $paymentData['email'] }}",
            first_name: "{{ $paymentData['first_name'] }}",
            last_name: "{{ $paymentData['last_name'] }}"
        }
    };
    

    if (typeof PaychanguCheckout !== "function") {
        alert("Payment system not loaded");
        return;
    }

    setTimeout(() => {
        PaychanguCheckout(data);
    }, 300);
}
</script>

</body>
</html>