<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class PaymentCallbackController extends Controller
{
    public function callback(Request $request)
    {
        $checkout = session('checkout_data');
        $cart = session('cart', []);

        if (!$checkout || empty($cart)) {
            return response()->json(['error' => 'Invalid session'], 400);
        }

        if ($request->has('tx_ref')) {
            session(['tx_ref' => $request->input('tx_ref')]);
        }

        // Create order
        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => 'ORD-' . time(),
            'total_amount' => $checkout['total_amount'],
            'delivery_address' => $checkout['delivery_address'],
            'status' => 'pending',
            'payment_status' => 'paid',
        ]);

        // Create order items
        foreach ($cart as $id => $qty) {
            $product = Product::find($id);

            if ($product) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $qty,
                    'price' => $product->price_per_kg,
                    'subtotal' => $product->price_per_kg * $qty,
                ]);
            }
        }

        // Save payment
        Payment::create([
            'order_id' => $order->id,
            'amount' => $checkout['total_amount'],
            'payment_method' => 'paychangu',
            'transaction_reference' => session('tx_ref'),
            'payment_date' => now(),
            'status' => 'successful',
        ]);

        // clear session/cart
        session()->forget('cart');
        session()->forget('checkout_data');

        return redirect()->route('myorders')
            ->with('success', 'Payment successful and order placed!');
    }
}