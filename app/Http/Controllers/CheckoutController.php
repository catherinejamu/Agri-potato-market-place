<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CheckoutController extends Controller
{
    public function index()
{
    $cart = session()->get('cart', []);

    $subtotal = 0;
    $cartItems = [];

    foreach ($cart as $productId => $quantity) {
        $product = \App\Models\Product::find($productId);

        if (!$product) continue;

        $lineTotal = $product->price_per_kg * $quantity;

        $subtotal += $lineTotal;

        $cartItems[] = [
            'product' => $product,
            'quantity' => $quantity,
            'subtotal' => $lineTotal
        ];
    }

    return view('checkout', [
        'cartItems' => $cartItems,
        'cartTotal' => $subtotal
    ]);
}

    public function checkout(Request $request)
{
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return back()->with('error', 'Cart is empty');
    }

    $amount = 0;

    foreach ($cart as $productId => $qty) {
        $product = \App\Models\Product::find($productId);

        if (!$product) continue;

        $amount += $product->price_per_kg * $qty;
    }

    $txRef = 'TX_' . uniqid();

    session(['payment_tx_ref' => $txRef]);

    $data = [
        "amount" => $amount,
        "currency" => "MWK",
        "email" => auth()->user()->email,
        "redirect_url" => "http://127.0.0.1:8000/payment/callback",
        "tx_ref" => $txRef,
        "return_url" => route('payment.success', ['tx_ref' => $txRef]),
    ];

    $response = \Illuminate\Support\Facades\Http::withToken(env('PAYCHANGU_SECRET_KEY'))
        ->post('https://api.paychangu.com/v1/payment', $data);

    if ($response->failed()) {
        return back()->with('error', $response->body());
    }

    $resp = $response->json();

    if (isset($resp['data']['checkout_url'])) {
        return redirect()->away($resp['data']['checkout_url']);
    }

    return back()->with('error', 'Payment failed');
}
public function proceed(Request $request)
{
    $request->validate([
        'delivery_address' => 'required|string|max:255',
        'paymentMethod' => 'required|in:mpamba,airtel',
    ]);

    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return back()->with('error', 'Cart is empty');
    }

    $total = 0;

    foreach ($cart as $id => $qty) {
        $product = \App\Models\Product::find($id);

        if (!$product) {
            continue;
        }

        $total += $product->price_per_kg * $qty;
    }

    session()->put('checkout', [
        'delivery_address' => $request->delivery_address,
        'payment_method' => $request->paymentMethod === 'airtel' ? 'Airtel Money' : 'TNM Mpamba',
        'total' => $total,
    ]);

    return redirect()->route('payment.page');
}
public function process(Request $request)
{
    $cart = session('cart', []);

    if (empty($cart)) {
        return redirect()->route('checkout')
            ->with('error', 'Cart is empty');
    }

    $total = 0;

    foreach ($cart as $id => $qty) {
        $product = \App\Models\Product::find($id);
        if (!$product) continue;

        $total += $product->price_per_kg * $qty;
    }

    session()->put('checkout', [
        'total' => $total,
        'delivery_address' => 'N/A'
    ]);

    return redirect()->route('payment.page');
}
}
