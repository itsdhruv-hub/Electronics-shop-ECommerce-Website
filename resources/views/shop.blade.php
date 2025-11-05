@extends('layouts.app')

@section('title', 'Shop - Shree Jalaram Electronics')

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border: none; border-radius: 12px; background: linear-gradient(135deg, #10b981, #059669);">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- Hero Section -->
<div class="hero-section text-center py-5 mb-5" style="background: linear-gradient(135deg, var(--color-dark) 0%, var(--color-primary) 100%); border-radius: 0 0 50px 50px; position: relative; overflow: hidden;">
    <div class="container">
        <h1 class="display-4 fw-bold text-white mb-3" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">Premium Electronics & Accessories</h1>
        <p class="lead text-white-50 mb-4">Discover quality products at unbeatable prices</p>
        <div class="row text-center">
            <div class="col-md-4 mb-3">
                <i class="fas fa-shield-alt fa-2x text-secondary mb-2"></i>
                <h6 class="text-white">Quality Assured</h6>
            </div>
            <div class="col-md-4 mb-3">
                <i class="fas fa-truck fa-2x text-secondary mb-2"></i>
                <h6 class="text-white">Fast Delivery</h6>
            </div>
            <div class="col-md-4 mb-3">
                <i class="fas fa-headset fa-2x text-secondary mb-2"></i>
                <h6 class="text-white">Expert Support</h6>
            </div>
        </div>
    </div>
    <div style="position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%); animation: float 6s ease-in-out infinite;"></div>
</div>

<!-- Products Grid -->
<div class="container">
    <div class="row g-4" id="product-list">
        @foreach($products as $product)
        <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
            <div class="product-card h-100" style="border: none; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.3s ease; background: white;">
                <!-- Product Image -->
                <div class="product-image position-relative" style="height: 280px; overflow: hidden;">
                    <img src="{{ $product->image }}" class="w-100 h-100" alt="{{ $product->name }}" style="object-fit: cover; transition: transform 0.3s ease;" onerror="this.onerror=null;this.src='https://placehold.co/400x300/CCCCCC/000000?text=Image+Error'">
                    <div class="image-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(30, 64, 175, 0.9); opacity: 0; transition: opacity 0.3s ease;">
                        <a href="{{ route('product.show', $product->id) }}" class="btn btn-light btn-lg rounded-pill px-4">
                            <i class="fas fa-eye me-2"></i>View Product
                        </a>
                    </div>
                    <!-- Category Badge -->
                    <span class="badge position-absolute top-0 end-0 m-3 px-3 py-2" style="background: linear-gradient(45deg, var(--color-secondary), #f59e0b); color: var(--color-dark); font-weight: 600; border-radius: 20px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);">{{ $product->category->name ?? 'Uncategorized' }}</span>
                </div>

                <!-- Product Details -->
                <div class="product-details p-4">
                    <a href="{{ route('product.show', $product->id) }}" style="text-decoration: none; color: inherit;">
                        <h5 class="product-title mb-2" style="color: var(--color-dark); font-weight: 700; font-size: 1.1rem; line-height: 1.3; transition: color 0.3s ease;">{{ $product->name }}</h5>
                    </a>
                    <div class="product-price mb-3">
                        <span class="price-current fw-bold" style="font-size: 1.5rem; color: var(--color-primary);">₹{{ number_format($product->price, 0, '.', ',') }}</span>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons d-flex gap-2">
                        <form method="POST" action="{{ route('cart.add') }}" class="flex-fill">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-primary-custom w-100 rounded-pill py-2" style="font-weight: 600; transition: all 0.3s ease;">
                                <i class="fas fa-cart-plus me-2"></i>Add to Cart
                            </button>
                        </form>
                        <form method="POST" action="{{ route('wishlist.add') }}" class="flex-fill">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="btn btn-outline-danger w-100 rounded-pill py-2" style="font-weight: 600; transition: all 0.3s ease; border: 2px solid;">
                                <i class="fas fa-heart me-2"></i>Wishlist
                            </button>
                        </form>
                    </div>

                    <!-- WhatsApp Button -->
                    <a href="https://wa.me/919428424115?text=Hi, I am interested in {{ urlencode($product->name) }}. Product link: {{ urlencode(route('shop') . '#product-' . $product->id) }}. Can you provide more details?" target="_blank" class="btn btn-success w-100 rounded-pill py-2 mt-2" style="font-weight: 600; background: linear-gradient(45deg, #25d366, #128c7e); border: none;">
                        <i class="fab fa-whatsapp me-2"></i>Ask on WhatsApp
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

@section('scripts')
<script>
function quickView(productId) {
    // Placeholder for quick view functionality
    alert('Quick view for product ' + productId + ' - Feature coming soon!');
}

// Add hover effects
document.addEventListener('DOMContentLoaded', function() {
    const productCards = document.querySelectorAll('.product-card');

    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
            this.style.boxShadow = '0 20px 40px rgba(0,0,0,0.15)';
            const img = this.querySelector('img');
            if (img) img.style.transform = 'scale(1.05)';
            const overlay = this.querySelector('.image-overlay');
            if (overlay) overlay.style.opacity = '1';
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 10px 30px rgba(0,0,0,0.1)';
            const img = this.querySelector('img');
            if (img) img.style.transform = 'scale(1)';
            const overlay = this.querySelector('.image-overlay');
            if (overlay) overlay.style.opacity = '0';
        });
    });
});
</script>
@endsection

<style>
@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
}

.product-card:hover .product-image img {
    transform: scale(1.05);
}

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
</style>
