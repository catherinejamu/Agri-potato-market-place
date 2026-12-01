<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;
use App\Models\User;

class ProductController extends Controller
{
    // Customer - Browse products (Buy page)
    public function index(Request $request)
    {

    $query = Product::with('farmer')
        ->where('stock_quantity', '>', 0)
        ->where('status', 'available');
        
        // Search by name or farmer name
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhereHas('farmer', function ($fq) use ($search) {
                      $fq->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        // Filter by farmer
        if ($request->has('farmer_id') && !empty($request->farmer_id)) {
            $query->where('farmer_id', $request->farmer_id);
        }

        // Filter by price range
        if ($request->has('price_min') && !empty($request->price_min)) {
            $query->where('price_per_kg', '>=', $request->price_min);
        }
        if ($request->has('price_max') && !empty($request->price_max)) {
            $query->where('price_per_kg', '<=', $request->price_max);
        }

        $products = $query->get();

        // Get farmers for filter
        $farmers = User::where('role', 'farmer')
            ->whereHas('products', function ($q) {
                $q->where('stock_quantity', '>', 0);
            })
            ->orderBy('name')
            ->get();

        // Get cart count
        $cartCount = array_sum(session('cart', []));

        return view('buy', compact('products', 'farmers', 'cartCount'));
    }

    // Admin - View all products
    public function adminIndex()
    {
        $products = Product::with('farmer')->get();
        $farmers = User::where('role', 'farmer')->orderBy('name')->get();
        return view('admin.products', compact('products', 'farmers'));
    }

    // Admin - Store new product
    public function adminStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'farmer_id' => 'required|exists:users,id',
            'price_per_kg' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'grade' => 'nullable|string|max:50',
            'image' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'status' => 'required|in:available,outofstock',
        ]);

        $imagePath = $request->file('image')->store('products', 'public');
        $imageUrl = Storage::url($imagePath);

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'farmer_id' => $request->farmer_id,
            'price_per_kg' => $request->price_per_kg,
            'stock_quantity' => $request->stock_quantity,
            'grade' => $request->grade,
            'image' => $imageUrl,
            'status' => $request->status,
        ]);

        return back()->with('success', 'Product added successfully!');
    }

    public function adminUpdate(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'farmer_id' => 'required|exists:users,id',
            'price_per_kg' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'grade' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'status' => 'required|in:available,out_of_stock,delisted',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image = Storage::url($imagePath);
        }

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'farmer_id' => $request->farmer_id,
            'price_per_kg' => $request->price_per_kg,
            'stock_quantity' => $request->stock_quantity,
            'grade' => $request->grade,
            'status' => $request->status,
        ]);

        return back()->with('success', 'Product updated successfully!');
    }

    public function adminDelist(Product $product)
    {
        $product->update(['status' => 'delisted']);
        return back()->with('success', 'Product marked as delisted.');
    }

    // Show single product
    public function show(Product $product)
    {
        return view('product.show', compact('product'));
    }

    // Add product to cart
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::find($request->product_id);

        if ($request->quantity > $product->stock_quantity) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not enough stock available.'
                ]);
            }
            return back()->with('error', 'Not enough stock available.');
        }

        $cart = session('cart', []);
        $cart[$request->product_id] = min(($cart[$request->product_id] ?? 0) + $request->quantity, $product->stock_quantity);
        session(['cart' => $cart]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Product added to cart!',
                'cart_count' => array_sum($cart)
            ]);
        }

        return back()->with('success', 'Product added to cart!');
    }

    // Customer - View cart items from session
    public function cart()
    {
        $cart = session('cart', []);
        $productIds = array_keys($cart);
        $products = Product::with('farmer')->whereIn('id', $productIds)->get();

        $cartItems = $products->map(function ($product) use ($cart) {
            $quantity = $cart[$product->id] ?? 0;
            return [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $product->price_per_kg * $quantity,
            ];
        });

        $cartTotal = $cartItems->sum('subtotal');

        return view('cart', compact('cartItems', 'cartTotal'));
    }

    public function updateCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::find($request->product_id);
        $quantity = min($request->quantity, $product->stock_quantity);

        $cart = session('cart', []);
        if ($quantity > 0) {
            $cart[$product->id] = $quantity;
        }
        session(['cart' => $cart]);

        return back()->with('success', 'Cart updated successfully!');
    }

    public function removeFromCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $cart = session('cart', []);
        unset($cart[$request->product_id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Item removed from cart.');
    }

    // Customer - Checkout page
    public function checkout()
    {
        $cart = session('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('buy')->with('error', 'Your cart is empty.');
        }

        $productIds = array_keys($cart);
        $products = Product::with('farmer')->whereIn('id', $productIds)->get();

        $cartItems = $products->map(function ($product) use ($cart) {
            $quantity = $cart[$product->id] ?? 0;
            return [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $product->price_per_kg * $quantity,
            ];
        });

        $cartTotal = $cartItems->sum('subtotal');

        return view('checkout', compact('cartItems', 'cartTotal'));
    }
}
