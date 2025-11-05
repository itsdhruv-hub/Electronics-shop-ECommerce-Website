<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Product;
use App\Models\ServiceRequest;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Wishlist;

class ShopController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {
        return view('services');
    }

    public function shop()
    {
        $products = Product::all();
        $cartCount = Cart::where('session_id', session()->getId())->sum('quantity');
        $wishlistCount = Wishlist::where('session_id', session()->getId())->count();
        return view('shop', compact('products', 'cartCount', 'wishlistCount'));
    }

    public function showProduct($id)
    {
        $product = Product::findOrFail($id);
        $cartCount = Cart::where('session_id', session()->getId())->sum('quantity');
        $wishlistCount = Wishlist::where('session_id', session()->getId())->count();
        return view('product', compact('product', 'cartCount', 'wishlistCount'));
    }

    public function cart()
    {
        $cartItems = Cart::with('product')
                         ->where('session_id', session()->getId())
                         ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('cart', compact('cartItems', 'total'));
    }

    public function confirmation()
    {
        return view('confirmation');
    }

    public function wishlist()
    {
        $wishlistItems = Wishlist::with('product')
                                 ->where('session_id', session()->getId())
                                 ->get();

        return view('wishlist', compact('wishlistItems'));
    }

    public function admin()
    {
        $products = Product::all();
        $serviceRequests = ServiceRequest::all();
        $orders = Order::all();

        return view('admin', compact('products', 'serviceRequests', 'orders'));
    }



    // Cart API Methods
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $sessionId = session()->getId();
        $productId = $request->product_id;
        $quantity = $request->quantity;

        $cartItem = Cart::where('session_id', $sessionId)
                        ->where('product_id', $productId)
                        ->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $quantity);
        } else {
            Cart::create([
                'session_id' => $sessionId,
                'product_id' => $productId,
                'quantity' => $quantity
            ]);
        }

        return redirect()->route('shop')->with('success', 'Product added to cart');
    }

    public function removeFromCart($id)
    {
        Cart::where('session_id', session()->getId())
            ->where('product_id', $id)
            ->delete();

        return redirect()->route('cart')->with('success', 'Product removed from cart');
    }

    public function getCart()
    {
        $cartItems = Cart::with('product')
                         ->where('session_id', session()->getId())
                         ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('cart', compact('cartItems', 'total'));
    }

    public function updateCartQuantity(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1'
        ]);

        Cart::where('session_id', session()->getId())
            ->where('product_id', $request->product_id)
            ->update(['quantity' => $request->quantity]);

        return redirect()->route('cart')->with('success', 'Cart updated');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'customer_phone' => 'required|string',
            'customer_address' => 'required|string',
            'payment_method' => 'required|string'
        ]);

        $cartItems = Cart::with('product')
                         ->where('session_id', session()->getId())
                         ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Cart is empty');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $order = Order::create([
            'order_id' => 'SJE-ODR-' . time(),
            'date' => now()->format('Y-m-d'),
            'total' => $total,
            'status' => 'Processing',
            'customer' => $request->customer_name,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'payment_method' => $request->payment_method
        ]);

        // Clear cart
        Cart::where('session_id', session()->getId())->delete();

        return redirect()->route('confirmation')->with('order_id', $order->order_id);
    }

    public function submitServiceRequest(Request $request)
    {
        $request->validate([
            'customerName' => 'required|string',
            'customerPhone' => 'required|string',
            'customerAddress' => 'required|string',
            'productIssue' => 'required|string',
            'availableDateTime' => 'required|string'
        ]);

        ServiceRequest::create([
            'request_id' => 'SR-' . time(),
            'name' => $request->customerName,
            'phone' => $request->customerPhone,
            'address' => $request->customerAddress,
            'issue' => $request->productIssue,
            'date' => now()->format('Y-m-d'),
            'available' => $request->availableDateTime,
            'status' => 'New'
        ]);

        return redirect()->route('services')->with('success', 'Service request submitted successfully! We will call you soon.');
    }

    // Admin API Methods
    public function addProduct(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'category' => 'required|string',
            'image' => 'required|string'
        ]);

        $product = Product::create($request->all());

        return response()->json([
            'success' => true,
            'product' => $product,
            'message' => 'Product added successfully'
        ]);
    }

    public function getProducts(): JsonResponse
    {
        $products = Product::all();
        return response()->json($products);
    }

    public function getOrders(): JsonResponse
    {
        $orders = Order::all();
        return response()->json($orders);
    }

    public function getServiceRequests(): JsonResponse
    {
        $serviceRequests = ServiceRequest::all();
        return response()->json($serviceRequests);
    }

    public function updateServiceRequestStatus(Request $request, $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|string|in:New,Scheduled,Completed,Cancelled'
        ]);

        $serviceRequest = ServiceRequest::findOrFail($id);
        $serviceRequest->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully'
        ]);
    }

    // Wishlist API Methods
    public function addToWishlist(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $sessionId = session()->getId();
        $productId = $request->product_id;

        $wishlistItem = Wishlist::where('session_id', $sessionId)
                                ->where('product_id', $productId)
                                ->first();

        if (!$wishlistItem) {
            Wishlist::create([
                'session_id' => $sessionId,
                'product_id' => $productId
            ]);
        }

        return redirect()->route('shop')->with('success', 'Product added to wishlist');
    }

    public function removeFromWishlist($id)
    {
        Wishlist::where('session_id', session()->getId())
                ->where('product_id', $id)
                ->delete();

        return redirect()->route('wishlist')->with('success', 'Product removed from wishlist');
    }
}
