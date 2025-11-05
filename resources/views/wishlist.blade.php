@extends('layouts.app')

@section('title', 'Wishlist - Shree Jalaram Electronics')

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<h2 class="section-header">My Wishlist</h2>
@if($wishlistItems->isEmpty())
<div class="text-center mt-5">
    <i class="fas fa-heart-broken fa-3x text-muted mb-3"></i>
    <h4 class="text-muted">Your wishlist is empty</h4>
    <p class="text-muted">Add products you like to your wishlist for later.</p>
    <a href="{{ route('shop') }}" class="btn btn-primary-custom">Browse Products</a>
</div>
@else
<div id="wishlist-list" class="d-flex flex-wrap justify-content-center gap-4">
    @foreach($wishlistItems as $item)
    <div class="mb-4">
        <div class="card card-custom" style="width: 350px; height: 500px;">
            <img src="{{ $item->product->image }}" class="card-img-top p-3 rounded-t-4" alt="{{ $item->product->name }}" style="height: 250px; width: 100%; object-fit: cover;" onerror="this.onerror=null;this.src='https://placehold.co/400x300/CCCCCC/000000?text=Image+Error'">
            <div class="card-body d-flex flex-column">
                <span class="badge bg-secondary-custom text-dark mb-2 align-self-start">{{ $item->product->category }}</span>
                <h6 class="card-title fw-bold text-dark">{{ $item->product->name }}</h6>
                <p class="card-text text-primary fw-bold mt-auto fs-4">₹{{ number_format($item->product->price, 0, '.', ',') }}</p>
                <div class="d-flex gap-2 mt-2">
                    <form method="POST" action="{{ route('cart.add') }}" class="flex-fill">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-primary-custom w-100">
                            <i class="fas fa-cart-plus me-2"></i> Add to Cart
                        </button>
                    </form>
                    <form method="POST" action="{{ route('wishlist.remove', $item->product->id) }}" class="flex-fill">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-heart-broken me-2"></i> Remove
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection

@section('scripts')
@endsection
