<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function page()
    {
        $checkout = session('checkout');

        if (!$checkout) {
            return redirect()->route('checkout')
                ->with('error', 'Checkout session expired');
        }

        $txRef = 'TX_' . uniqid();
        session(['payment_tx_ref' => $txRef]);

        $paymentData = [
            'amount' => $checkout['total'],
            'email' => auth()->user()->email,
            'first_name' => auth()->user()->name,
            'last_name' => '',
            'tx_ref' => $txRef,
        ];

        return view('payment.pay', compact('paymentData'));
    }

    public function success(Request $request)
    {
        $txRef = $request->query('tx_ref', session('payment_tx_ref'));

        if (!$txRef) {
            return redirect()->route('payment.failed')
                ->with('error', 'Missing payment reference');
        }

        if (!$this->finalizeSuccessfulPayment($txRef)) {
            return redirect()->route('payment.failed')
                ->with('error', 'Payment could not be completed');
        }

        return view('payment.success');
    }

    public function callback(Request $request)
    {
        $txRef = $request->input('tx_ref', $request->query('tx_ref', session('payment_tx_ref')));

        if (!$txRef) {
            return redirect()->route('payment.failed')
                ->with('error', 'Missing payment reference');
        }

        $this->finalizeSuccessfulPayment($txRef);

        return redirect()->route('payment.success', ['tx_ref' => $txRef]);
    }

    public function failed(Request $request)
    {
        return view('payment.failed');
    }

    protected function finalizeSuccessfulPayment(string $txRef): bool
    {
        $existingPayment = Payment::where('transaction_reference', $txRef)->first();

        if ($existingPayment) {
            session()->forget(['cart', 'checkout', 'payment_tx_ref']);
            return true;
        }

        $checkout = session('checkout');
        $cart = session('cart', []);

        if (!$checkout || empty($cart)) {
            return false;
        }

        DB::transaction(function () use ($checkout, $cart, $txRef) {
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => 'ORD-' . time() . '-' . random_int(1000, 9999),
                'total_amount' => $checkout['total'],
                'delivery_address' => $checkout['delivery_address'],
                'status' => 'pending',
                'payment_status' => 'paid',
            ]);

            foreach ($cart as $productId => $qty) {
                $product = Product::find($productId);

                if (!$product) {
                    continue;
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $product->price_per_kg,
                    'subtotal' => $product->price_per_kg * $qty,
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'amount' => $checkout['total'],
                'payment_method' => $checkout['payment_method'] ?? 'TNM Mpamba',
                'transaction_reference' => $txRef,
                'payment_date' => now(),
                'status' => 'completed',
            ]);
        });

        session()->forget(['cart', 'checkout', 'payment_tx_ref']);

        return true;
    }
}
