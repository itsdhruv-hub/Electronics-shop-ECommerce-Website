<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Shree Jalaram Electronics - The Repair Doctor')</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            /* NEW MODERN COLORS: Deep Indigo & Vibrant Gold */
            --color-primary: #1E40AF;       /* Royal Blue for trust/action */
            --color-secondary: #FBBF24;     /* Vibrant Gold/Amber for energy/CTA */
            --color-dark: #102A43;          /* Deep Indigo for headers/text */
            --color-background: #F9FAFB;    /* Very light gray background */
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--color-background);
        }

        /* Custom Navigation Bar Styling */
        .navbar-custom {
            background-color: var(--color-dark) !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .nav-link-custom {
            color: #ffffff !important;
            transition: color 0.3s, background-color 0.3s;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
        }

        .nav-link-custom:hover {
            color: var(--color-secondary) !important;
        }

        .btn-primary-custom {
            background-color: var(--color-primary);
            border-color: var(--color-primary);
            transition: background-color 0.3s, transform 0.2s;
            font-weight: 600;
            color: #FFFFFF; /* Ensure white text on dark primary color */
        }

        /* Adjusted hover for better contrast */
        .btn-primary-custom:hover {
            background-color: #1D3A9E; /* Slightly darker Royal Blue on hover */
            border-color: #1D3A9E;
            color: #FFFFFF;
        }


        .btn-secondary-custom {
            background-color: var(--color-secondary);
            border-color: var(--color-secondary);
            color: var(--color-dark);
            font-weight: 600;
            transition: background-color 0.3s, transform 0.2s;
        }

        .btn-primary-custom:hover, .btn-secondary-custom:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        /* Highlight cards for product/service */
        .card-custom {
            border-radius: 1rem;
            border: none;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            height: 100%;
        }

        .card-custom:hover {
            transform: translateY(-5px);
        }

        .section-header {
            color: var(--color-dark);
            font-weight: 900;
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
        }

        .section-header::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background-color: var(--color-secondary);
            margin: 0.5rem auto 0;
            border-radius: 2px;
        }

        /* Hero section specific styling */
        .hero-section {
            /* Updated gradient for new scheme */
            background: linear-gradient(135deg, var(--color-dark) 0%, var(--color-primary) 100%);
            color: white;
            padding: 6rem 0;
            border-radius: 0 0 2rem 2rem;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .hero-section {
                padding: 4rem 0;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Bootstrap Navbar (Navigation) -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold" href="{{ route('home') }}">
                <i class="fas fa-bolt text-secondary me-2 fs-4"></i>
                <span class="text-white">SHREE JALARAM</span> <span class="text-primary ms-1">ELECTRONICS</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom {{ request()->routeIs('shop') ? 'active' : '' }}" href="{{ route('shop') }}">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-sm btn-secondary-custom px-3 py-1 ms-lg-3 d-flex align-items-center" href="{{ route('cart') }}">
                            <i class="fas fa-shopping-cart me-2"></i>
                            Cart (<span id="cart-count">{{ $cartCount ?? 0 }}</span>)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-sm btn-outline-danger px-3 py-1 ms-lg-2 d-flex align-items-center" href="{{ route('wishlist') }}">
                            <i class="fas fa-heart me-2"></i>
                            Wishlist (<span id="wishlist-count">{{ $wishlistCount ?? 0 }}</span>)
                        </a>
                    </li>
                    <!-- ADMIN LINK REMOVED FROM NAVBAR -->
                </ul>
            </div>
        </div>
    </nav>
    <!-- End Navbar -->

    <!-- Main Content Container -->
    <main class="container my-5">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-1">&copy; 2025 Shree Jalaram Electronics. All rights reserved.</p>
            <p class="small mb-0">Contact: <a href="tel:9428424115" class="text-secondary text-decoration-none fw-bold">9428424115</a> | Visit Us Today!</p>

            <!-- DISCREET ADMIN ACCESS POINT - NOW SUBTLY HIDDEN WITH DARK COLOR -->
            <p class="small mt-1 mb-0">
                <a href="{{ route('admin.login') }}" class="text-decoration-none" style="color: #303030 !important;">
                    <i class="fas fa-cog fa-xs"></i> Admin Portal
                </a>
            </p>
            <!-- END ADMIN ACCESS POINT -->
        </div>
    </footer>
    <!-- End Footer -->

    <!-- Service Request Modal -->
    <div class="modal fade" id="serviceRequestModal" tabindex="-1" aria-labelledby="serviceRequestModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 shadow-lg">
                <div class="modal-header bg-secondary-custom text-dark rounded-top-4">
                    <h5 class="modal-title fw-bold" id="serviceRequestModalLabel"><i class="fas fa-hand-holding-box me-2"></i> Book In-Home Service</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted small mb-3">Service starting charge: **₹499**. We will call you within 24 hours to confirm the appointment.</p>
                    <form id="serviceRequestForm">
                        <div class="mb-3">
                            <label for="customerName" class="form-label">Your Name</label>
                            <input type="text" class="form-control" id="customerName" required>
                        </div>
                        <div class="mb-3">
                            <label for="customerPhone" class="form-label">Phone Number (9428424115 is for us!)</label>
                            <input type="tel" class="form-control" id="customerPhone" required>
                        </div>
                        <div class="mb-3">
                            <label for="customerAddress" class="form-label">Your Full Address (Vadodara only)</label>
                            <textarea class="form-control" id="customerAddress" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="productIssue" class="form-label">Product Issue / Type of Appliance</label>
                            <input type="text" class="form-control" id="productIssue" placeholder="e.g., LED TV dead screen, AC not cooling" required>
                        </div>
                        <div class="mb-3">
                            <label for="availableDateTime" class="form-label">Preferred Availability Date/Time</label>
                            <input type="datetime-local" class="form-control" id="availableDateTime" required>
                        </div>
                        <button type="button" class="btn btn-secondary-custom w-100 mt-3" onclick="submitServiceRequest()"><i class="fas fa-paper-plane me-2"></i> Submit Request</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End Service Request Modal -->

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')
</body>
</html>
