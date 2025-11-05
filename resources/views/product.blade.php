@extends('layouts.app')

@section('title', $product->name . ' - Shree Jalaram Electronics')

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border: none; border-radius: 12px; background: linear-gradient(135deg, #10b981, #059669);">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-4">
    <div class="container">
        <ol class="breadcrumb" style="background: transparent; padding: 0;">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: var(--color-primary); text-decoration: none;">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('shop') }}" style="color: var(--color-primary); text-decoration: none;">Shop</a></li>
            <li class="breadcrumb-item active" aria-current="page" style="color: var(--color-dark);">{{ $product->name }}</li>
        </ol>
    </div>
</nav>

<!-- Product Details Section -->
<div class="container">
    <div class="row g-5">
        <!-- Product Image -->
        <div class="col-lg-6">
            <div class="product-image-container" style="border-radius: 20px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
                <img src="{{ $product->image }}" class="w-100" alt="{{ $product->name }}" style="height: 500px; object-fit: cover;" onerror="this.onerror=null;this.src='https://placehold.co/600x500/CCCCCC/000000?text=Image+Error'">
            </div>
        </div>

        <!-- Product Information -->
        <div class="col-lg-6">
            <div class="product-info">
                <!-- Category Badge -->
                <span class="badge mb-3 px-3 py-2" style="background: linear-gradient(45deg, var(--color-secondary), #f59e0b); color: var(--color-dark); font-weight: 600; border-radius: 20px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);">{{ $product->category->name ?? 'Uncategorized' }}</span>

                <!-- Product Title -->
                <h1 class="product-title mb-3" style="color: var(--color-dark); font-weight: 700; font-size: 2.5rem; line-height: 1.2;">{{ $product->name }}</h1>

                <!-- Product Price -->
                <div class="product-price mb-4">
                    <span class="price-current fw-bold" style="font-size: 2.5rem; color: var(--color-primary);">₹{{ number_format($product->price, 0, '.', ',') }}</span>
                </div>

                <!-- Product Description (if available) -->
                @if($product->description ?? false)
                <div class="product-description mb-4">
                    <h5 class="mb-3" style="color: var(--color-dark); font-weight: 600;">Description</h5>
                    <p style="color: #6b7280; line-height: 1.6; font-size: 1.1rem;">{{ $product->description }}</p>
                </div>
                @endif

                <!-- Action Buttons -->
                <div class="action-buttons d-flex gap-3 mb-4">
                    <form method="POST" action="{{ route('cart.add') }}" class="flex-fill">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-primary-custom w-100 py-3 rounded-pill" style="font-weight: 600; font-size: 1.1rem; transition: all 0.3s ease;">
                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                        </button>
                    </form>
                    <form method="POST" action="{{ route('wishlist.add') }}" class="flex-fill">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit" class="btn btn-outline-danger w-100 py-3 rounded-pill" style="font-weight: 600; font-size: 1.1rem; transition: all 0.3s ease; border: 2px solid;">
                            <i class="fas fa-heart me-2"></i>Add to Wishlist
                        </button>
                    </form>
                </div>

                <!-- WhatsApp Button -->
                <a href="https://wa.me/919428424115?text=Hi, I am interested in {{ urlencode($product->name) }}. Product link: {{ urlencode(route('product.show', $product->id)) }}. Can you provide more details?" target="_blank" class="btn btn-success w-100 py-3 rounded-pill mb-4" style="font-weight: 600; font-size: 1.1rem; background: linear-gradient(45deg, #25d366, #128c7e); border: none;">
                    <i class="fab fa-whatsapp me-2"></i>Ask on WhatsApp
                </a>

                <!-- Product Details -->
                <div class="product-details-card p-4" style="background: #f8fafc; border-radius: 15px; border: 1px solid #e2e8f0;">
                    <h5 class="mb-3" style="color: var(--color-dark); font-weight: 600;">Product Details</h5>
                    <div class="row">
                        <div class="col-sm-6 mb-2">
                            <strong style="color: var(--color-dark);">Product ID:</strong> #{{ $product->id }}
                        </div>
                        <div class="col-sm-6 mb-2">
                            <strong style="color: var(--color-dark);">Category:</strong> {{ $product->category->name ?? 'Uncategorized' }}
                        </div>
                        <div class="col-sm-6 mb-2">
                            <strong style="color: var(--color-dark);">Price:</strong> ₹{{ number_format($product->price, 0, '.', ',') }}
                        </div>
                        <div class="col-sm-6 mb-2">
                            <strong style="color: var(--color-dark);">Availability:</strong> <span style="color: #10b981;">In Stock</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Related Products Section (Optional) -->
<div class="container mt-5">
    <div class="text-center mb-4">
        <a href="{{ route('shop') }}" class="btn btn-outline-primary btn-lg rounded-pill px-5 py-3" style="font-weight: 600; border: 2px solid var(--color-primary);">
            <i class="fas fa-arrow-left me-2"></i>Back to Shop
        </a>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Add hover effects
document.addEventListener('DOMContentLoaded', function() {
    const productImage = document.querySelector('.product-image-container img');

    if (productImage) {
        productImage.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05)';
            this.style.transition = 'transform 0.3s ease';
        });

        productImage.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    }
});
</script>
@endsection

<style>
.btn-primary-custom:hover {
    background: linear-gradient(45deg, #1d4ed8, #1e40af);
    transform: translateY(-2px);
    box-shadow: 0 8px 15px rgba(30, 64, 175, 0.3);
}

.btn-outline-danger:hover {
    background: linear-gradient(45deg, #dc2626, #b91c1c);
    border-color: #dc2626;
    color: white;
    transform: translateY(-2px);
}

.btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 15px rgba(37, 211, 102, 0.3);
}

.btn-outline-primary:hover {
    background: var(--color-primary);
    border-color: var(--color-primary);
    color: white;
    transform: translateY(-2px);
}
</style>
