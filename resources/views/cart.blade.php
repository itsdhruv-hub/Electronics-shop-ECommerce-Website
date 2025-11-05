@extends('layouts.app')

@section('title', 'Cart - Shree Jalaram Electronics')

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<h2 class="section-header">Your Cart</h2>
@if($cartItems->count() > 0)
<div class="row g-4">
    @foreach($cartItems as $item)
    <div class="col-md-12">
        <div class="card card-custom mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <img src="{{ $item->product->image }}" class="me-3 rounded" style="width: 80px; height: 80px; object-fit: cover;" alt="{{ $item->product->name }}">
                    <div>
                        <h5 class="card-title mb-1">{{ $item->product->name }}</h5>
                        <p class="card-text text-primary fw-bold">₹{{ number_format($item->product->price, 0, '.', ',') }}</p>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <form method="POST" action="{{ route('cart.update.quantity') }}" class="d-inline me-2">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                        <input type="number" name="quantity" class="form-control" style="width: 80px;" value="{{ $item->quantity }}" min="1">
                        <button type="submit" class="btn btn-secondary btn-sm ms-1">Update</button>
                    </form>
                    <form method="POST" action="{{ route('cart.remove', $item->product_id) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
<div class="card card-custom mt-4">
    <div class="card-body">
        <h4 class="text-end">Total: ₹{{ number_format($total, 0, '.', ',') }}</h4>
        <button class="btn btn-primary-custom w-100 mt-3" data-bs-toggle="modal" data-bs-target="#checkoutModal">
            <i class="fas fa-credit-card me-2"></i> Proceed to Checkout
        </button>
    </div>
</div>
@else
<p class="text-center">Your cart is empty.</p>
@endif

<!-- Checkout Modal -->
<div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg">
            <div class="modal-header bg-secondary-custom text-dark rounded-top-4">
                <h5 class="modal-title fw-bold" id="checkoutModalLabel"><i class="fas fa-credit-card me-2"></i> Checkout</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form method="POST" action="{{ route('cart.checkout') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="customer_name" class="form-label">Your Name</label>
                        <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="customer_phone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="customer_phone" name="customer_phone" required>
                    </div>
                    <div class="mb-3">
                        <label for="customer_address" class="form-label">Your Full Address</label>
                        <textarea class="form-control" id="customer_address" name="customer_address" rows="2" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Payment Method</label>
                        <select class="form-control" id="payment_method" name="payment_method" required>
                            <option value="Cash on Delivery">Cash on Delivery</option>
                            <option value="Online Payment">Online Payment</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 mt-3">
                        <i class="fas fa-paper-plane me-2"></i> Place Order
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
