@extends('layouts.app')

@section('title', 'Order Confirmation - Shree Jalaram Electronics')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-5 text-center">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    </div>
                    <h2 class="card-title text-success fw-bold mb-3">Order Confirmed!</h2>
                    <p class="card-text text-muted mb-4">
                        Thank you for your order. Your order has been successfully placed and is being processed.
                    </p>
                    <div class="alert alert-info rounded-3">
                        <h5 class="alert-heading mb-2"><i class="fas fa-info-circle me-2"></i> Order Details</h5>
                        <p class="mb-1"><strong>Order ID:</strong> <span class="text-primary fw-bold">{{ session('order_id') }}</span></p>
                        <p class="mb-0"><strong>Status:</strong> <span class="badge bg-warning text-dark">Processing</span></p>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('home') }}" class="btn btn-primary-custom me-3">
                            <i class="fas fa-home me-2"></i> Back to Home
                        </a>
                        <a href="{{ route('shop') }}" class="btn btn-outline-primary">
                            <i class="fas fa-shopping-bag me-2"></i> Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
