@extends('layouts.app')

@section('title', 'Home - Shree Jalaram Electronics')

@section('content')
<header class="hero-section text-center mb-5">
    <div class="container">
        <h1 class="display-3 fw-bold mb-3">50+ Years of Trust: Your Electronics Doctor</h1>
        <p class="lead mb-4">Shree Jalaram Electronics: Repairing, Selling, and Servicing Vadodara's electronics since 1970s. Owner **Rakesh Parekh** is the ultimate repair expert.</p>
        <a href="{{ route('services') }}" class="btn btn-lg btn-secondary-custom shadow-lg me-3">
            <i class="fas fa-hand-holding-box me-2"></i> Book In-Home Repair (Starting ₹499)
        </a>
        <a href="{{ route('shop') }}" class="btn btn-lg btn-outline-light">
            <i class="fas fa-tv me-2"></i> View Products
        </a>
    </div>
</header>

<section class="mb-5">
    <h2 class="section-header">Our Core Expertise</h2>
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="card card-custom p-4 bg-primary text-white">
                <i class="fas fa-tools fa-3x mb-3"></i>
                <h5 class="fw-bold">Expert Repair</h5>
                <p>Unmatched skill in LCD, LED, AC, and all home appliances.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-4 bg-light text-dark">
                <i class="fas fa-home fa-3x mb-3 text-secondary-custom"></i>
                <h5 class="fw-bold">In-Home Service</h5>
                <p>Convenient repair team visits your house (starting ₹499).</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-4 bg-dark text-white">
                <i class="fas fa-lightbulb fa-3x mb-3 text-secondary"></i>
                <h5 class="fw-bold">Quality Sales</h5>
                <p>New remotes, lights, and certified second-hand TVs at best prices.</p>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    // Initialize cart count on page load
    document.addEventListener('DOMContentLoaded', () => {
        updateCartCount();
    });
</script>
@endsection
