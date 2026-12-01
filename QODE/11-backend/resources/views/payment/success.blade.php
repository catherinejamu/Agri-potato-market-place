<!DOCTYPE html>
<html>
<head>
    <title>Payment Successful - Agri-Potato Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .success-container {
            width: 100%;
            max-width: 480px;
        }

        .success-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12);
            padding: 40px 30px;
            text-align: center;
            border: none;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.6s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #4CAF50, #66BB6A, #4CAF50);
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {
            0%, 100% {
                background-position: 0% 0%;
            }
            50% {
                background-position: 100% 0%;
            }
        }

        .success-icon {
            width: 100px;
            height: 100px;
            background: #E8F5E9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 3.5rem;
            color: #4CAF50;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        .success-card h2 {
            color: #388E3C;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .success-card .subtitle {
            color: #6c757d;
            font-size: 1rem;
            margin-bottom: 5px;
        }

        .success-card .order-info {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .success-card .order-info strong {
            color: #388E3C;
        }

        /* Animated checkmark */
        .checkmark {
            stroke: #4CAF50;
            stroke-width: 4;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .checkmark-circle {
            animation: drawCircle 1s ease;
        }

        .checkmark-check {
            animation: drawCheck 0.8s ease 0.5s both;
        }

        @keyframes drawCircle {
            from {
                stroke-dasharray: 300;
                stroke-dashoffset: 300;
            }
            to {
                stroke-dasharray: 300;
                stroke-dashoffset: 0;
            }
        }

        @keyframes drawCheck {
            from {
                stroke-dasharray: 100;
                stroke-dashoffset: 100;
            }
            to {
                stroke-dasharray: 100;
                stroke-dashoffset: 0;
            }
        }

        .btn-primary {
            background: #4CAF50;
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-primary:hover {
            background: #388E3C;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.3);
        }

        .redirect-timer {
            margin-top: 20px;
            color: #6c757d;
            font-size: 0.9rem;
        }

        .redirect-timer .timer {
            font-weight: 700;
            color: #388E3C;
            font-size: 1.1rem;
        }

        /* Modal/Popup styling */
        .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .modal-header {
            border-bottom: none;
            padding: 25px 30px 0 30px;
            background: white;
        }

        .modal-header .btn-close {
            background: #f8f9fa;
            border-radius: 50%;
            padding: 8px;
            opacity: 1;
        }

        .modal-header .btn-close:hover {
            background: #e9ecef;
        }

        .modal-body {
            padding: 20px 30px 30px 30px;
            text-align: center;
        }

        .modal-body .modal-icon {
            font-size: 4rem;
            color: #4CAF50;
            margin-bottom: 10px;
        }

        .modal-body .modal-title {
            color: #388E3C;
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .modal-body .modal-subtitle {
            color: #6c757d;
            font-size: 1rem;
            margin-bottom: 5px;
        }

        .modal-footer {
            border-top: none;
            padding: 0 30px 25px 30px;
            justify-content: center;
            background: white;
        }

        /* Confetti animation */
        .confetti-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 9999;
            overflow: hidden;
        }

        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            animation: confettiFall 3s ease-in forwards;
        }

        @keyframes confettiFall {
            0% {
                transform: translateY(-10px) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(100vh) rotate(720deg);
                opacity: 0;
            }
        }

        @media (max-width: 576px) {
            .success-card {
                padding: 30px 20px;
            }

            .success-icon {
                width: 80px;
                height: 80px;
                font-size: 2.8rem;
            }

            .modal-body .modal-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

<!-- Success Popup Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
                <div class="modal-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <h2 class="modal-title">Payment Successful!</h2>
                <p class="modal-subtitle">Your order has been received and confirmed.</p>
                <p class="modal-subtitle" style="font-size: 0.9rem; color: #6c757d;">
                    You will be redirected to your orders in <strong id="redirectTimer">4</strong> seconds
                </p>
            </div>
            <div class="modal-footer">
                <a href="{{ route('myorders') }}" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-box-arrow-right"></i> View My Orders Now
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Main Page Content -->
<div class="success-container">
    <div class="success-card">
        
        <!-- Success Icon -->
        <div class="success-icon">
            <i class="bi bi-check-circle-fill"></i>
        </div>

        <!-- Header -->
        <h2>Payment Successful!</h2>
        <p class="subtitle">Your order has been received and confirmed</p>
        <p class="order-info">
            We'll send you a confirmation email shortly.
        </p>

        <!-- View My Orders Button -->
        <a href="{{ route('myorders') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-box-arrow-right"></i> View My Orders
        </a>

        <!-- Redirect Timer -->
        <div class="redirect-timer">
            Redirecting to your orders in <span class="timer" id="timerDisplay">4</span> seconds
        </div>

    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Show modal on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Show the success modal
        const modal = new bootstrap.Modal(document.getElementById('successModal'), {
            backdrop: 'static',
            keyboard: false
        });
        modal.show();

        // Start redirect timer
        let seconds = 4;
        const timerDisplay = document.getElementById('redirectTimer');
        const timerDisplay2 = document.getElementById('timerDisplay');

        const countdown = setInterval(() => {
            seconds--;
            if (timerDisplay) timerDisplay.textContent = seconds;
            if (timerDisplay2) timerDisplay2.textContent = seconds;

            if (seconds <= 0) {
                clearInterval(countdown);
                // Hide modal and redirect
                modal.hide();
                window.location.href = "{{ route('myorders') }}";
            }
        }, 1000);
    });

    // Close modal and redirect
    function closeModal() {
        window.location.href = "{{ route('myorders') }}";
    }

    // If user closes modal manually, redirect anyway
    document.addEventListener('hidden.bs.modal', function(event) {
        if (event.target.id === 'successModal') {
            window.location.href = "{{ route('myorders') }}";
        }
    });
</script>

</body>
</html>