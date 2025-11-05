<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shree Jalaram Electronics - The Repair Doctor</title>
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
            <a class="navbar-brand d-flex align-items-center fw-bold" href="#" onclick="showPage('home')">
                <i class="fas fa-bolt text-secondary me-2 fs-4"></i>
                <span class="text-white">SHREE JALARAM</span> <span class="text-primary ms-1">ELECTRONICS</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom active" aria-current="page" href="#" onclick="showPage('home')">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#" onclick="showPage('about')">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#" onclick="showPage('services')">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#" onclick="showPage('shop')">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-sm btn-secondary-custom px-3 py-1 ms-lg-3 d-flex align-items-center" href="#" onclick="showPage('cart')">
                            <i class="fas fa-shopping-cart me-2"></i>
                            Cart (<span id="cart-count">0</span>)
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
        <!-- 
            PAGE SECTIONS: All "pages" are divs that are shown/hidden by JavaScript 
        -->

        <!-- 1. HOME PAGE -->
        <div id="home" class="page-section">
            <header class="hero-section text-center mb-5">
                <div class="container">
                    <h1 class="display-3 fw-bold mb-3">50+ Years of Trust: Your Electronics Doctor</h1>
                    <p class="lead mb-4">Shree Jalaram Electronics: Repairing, Selling, and Servicing Vadodara's electronics since 1970s. Owner **Rakesh Parekh** is the ultimate repair expert.</p>
                    <a href="#" class="btn btn-lg btn-secondary-custom shadow-lg me-3" onclick="showPage('services')">
                        <i class="fas fa-hand-holding-box me-2"></i> Book In-Home Repair (Starting ₹499)
                    </a>
                    <a href="#" class="btn btn-lg btn-outline-light" onclick="showPage('shop')">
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
        </div>
        <!-- END HOME PAGE -->

        <!-- 2. ABOUT US PAGE -->
        <div id="about" class="page-section d-none">
            <h2 class="section-header">About Shree Jalaram Electronics</h2>
            <div class="row align-items-center">
                <div class="col-md-6 mb-4">
                    <img src="https://placehold.co/600x400/102A43/FFFFFF?text=Rakesh+Parekh+%26+Team" class="img-fluid rounded-4 shadow-lg" alt="Owner Rakesh Parekh and Team">
                </div>
                <div class="col-md-6">
                    <h3 class="text-primary fw-bold">A Legacy of 50+ Years</h3>
                    <p class="lead">Established over 50 years ago, Shree Jalaram Electronics is built on a foundation of trust, integrity, and unparalleled technical skill in Vadodara.</p>
                    
                    <h4 class="text-secondary-custom fw-bold mt-4">Rakesh Parekh: The Doctor of Repairing</h4>
                    <p>Our owner, **Rakesh Parekh**, is renowned in the community as **"the doctor of repairing"** for his near-magical ability to diagnose and fix even the most complex electronic failures in LCDs and LEDs. His decades of experience ensure every product handled receives the best care possible.</p>

                    <p>We are a family business dedicated to providing quality service, making us the go-to choice for repairing everything from a small kitchen mixture to a large screen AC or LED TV.</p>
                    
                    <h5 class="mt-4"><i class="fas fa-map-marker-alt me-2 text-primary"></i> Our Locations:</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check-circle me-2 text-success"></i> **Shop 1:** Shop No. GF-8, Aashram Complex, Mehsana Nagar Rd, Nizampura, Vadodara, Gujarat 390024.</li>
                        <li><i class="fas fa-check-circle me-2 text-success"></i> **Shop 2:** Vaidya complex in Khanderao market, Vadodara.</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- END ABOUT US PAGE -->

        <!-- 3. SERVICES PAGE -->
        <div id="services" class="page-section d-none">
            <h2 class="section-header">Our Comprehensive Services & Products</h2>
            <div class="row g-4">
                <!-- Service Card 1: Expert Repair -->
                <div class="col-lg-4 col-md-6">
                    <div class="card card-custom border-primary">
                        <div class="card-body p-4">
                            <h4 class="card-title text-primary fw-bold mb-3"><i class="fas fa-tv me-2"></i> Electronics Repair Clinic</h4>
                            <p class="card-text">We are specialists in the repair of virtually all home and office electronics appliances. Our expertise covers:</p>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">LCD/LED Televisions</li>
                                <li class="list-group-item">Air Conditioners (AC)</li>
                                <li class="list-group-item">Microwave Ovens</li>
                                <li class="list-group-item">Mixture Grinders and other small appliances</li>
                            </ul>
                            <p class="mt-3 text-secondary-custom fw-bold">Trust the doctor of repairing, Rakesh Bhai, with your product.</p>
                        </div>
                    </div>
                </div>

                <!-- Service Card 2: In-Home Service (With Modal Trigger) -->
                <div class="col-lg-4 col-md-6">
                    <div class="card card-custom border-secondary">
                        <div class="card-body p-4">
                            <h4 class="card-title text-secondary-custom fw-bold mb-3"><i class="fas fa-truck-moving me-2"></i> Door-Step Repair Service</h4>
                            <p class="card-text">Can't bring your heavy appliance to the shop? Our dedicated team will come to your home to repair your products.</p>
                            <div class="alert alert-warning fw-bold text-center mt-3">
                                Starting Price: ₹499
                            </div>
                            <p class="small text-muted">Note: The ₹499 covers the visit and diagnosis; the final repair charge is separate and will be quoted on inspection.</p>
                            <!-- Updated to open the modal -->
                            <button class="btn btn-secondary-custom w-100 mt-3" data-bs-toggle="modal" data-bs-target="#serviceRequestModal"><i class="fas fa-calendar-check me-2"></i> Request Home Service</button>
                        </div>
                    </div>
                </div>
                
                <!-- Service Card 3: Product Sales -->
                <div class="col-lg-4 col-md-6">
                    <div class="card card-custom border-dark">
                        <div class="card-body p-4">
                            <h4 class="card-title text-dark fw-bold mb-3"><i class="fas fa-lightbulb me-2"></i> New & Second-Hand Sales</h4>
                            <p class="card-text">We offer quality products at the best prices:</p>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">New TV and AC Remotes</li>
                                <li class="list-group-item">New Home and Appliance Lights</li>
                                <li class="list-group-item text-primary fw-bold">Certified Second-Hand LCD/LED TVs (Best Price Guarantee)</li>
                            </ul>
                            <p class="mt-3">Visit our shop for the best experience and to check available inventory.</p>
                            <a href="#" onclick="showPage('shop')" class="btn btn-primary-custom w-100 mt-3"><i class="fas fa-cart-plus me-2"></i> Shop Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END SERVICES PAGE -->

        <!-- 4. SHOP PAGE -->
        <div id="shop" class="page-section d-none">
            <h2 class="section-header">Shop Electronics & Accessories</h2>
            <div id="product-list" class="row g-4">
                <!-- Products will be generated here by JavaScript -->
            </div>
        </div>
        <!-- END SHOP PAGE -->

        <!-- 5. CART PAGE -->
        <div id="cart" class="page-section d-none">
            <h2 class="section-header">Your Shopping Cart</h2>
            <div id="cart-content" class="table-responsive">
                <!-- Cart table will be rendered here -->
            </div>

            <!-- DELIVERY SECTION -->
            <div id="delivery-options" class="my-4 p-4 bg-white rounded-4 shadow-sm border border-primary">
                <h5 class="text-dark fw-bold mb-3"><i class="fas fa-map-marker-alt me-2 text-primary"></i> Delivery Details</h5>
                <div class="mb-3">
                    <label for="deliveryCity" class="form-label">Delivery City</label>
                    <input type="text" class="form-control" id="deliveryCity" value="Vadodara" required>
                    <div class="form-text text-danger mt-2 fw-bold">
                        <i class="fas fa-exclamation-triangle me-1"></i> We currently only accept orders for delivery within **Vadodara**.
                    </div>
                    <div class="form-text text-warning mt-2 fw-bold">
                        <i class="fas fa-motorcycle me-1"></i> Delivery charges are **extra** and will be calculated as per kilometer distance in the final bill.
                    </div>
                </div>
            </div>

            <!-- PAYMENT SELECTION SECTION -->
            <div id="payment-options" class="my-4 p-4 bg-white rounded-4 shadow-sm border border-primary">
                <h5 class="text-dark fw-bold mb-3"><i class="fas fa-wallet me-2 text-secondary-custom"></i> Select Payment Method</h5>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="paymentMethod" id="paymentOnline" value="online" checked>
                    <label class="form-check-label fw-bold text-primary" for="paymentOnline">
                        Online Payment (Card, UPI, Net Banking)
                    </label>
                    <div class="small text-muted ps-4">
                        <span class="badge bg-primary-custom text-white">Dummy Gateway</span> Your payment will be simulated for this high-level demo.
                    </div>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="paymentMethod" id="paymentCOD" value="cod">
                    <label class="form-check-label fw-bold text-secondary-custom" for="paymentCOD">
                        Cash on Delivery (COD)
                    </label>
                    <div class="small text-muted ps-4">
                        <span class="badge bg-secondary-custom text-dark">Pay Later</span> Pay at your doorstep upon delivery. 
                    </div>
                </div>
            </div>
            <!-- END PAYMENT SELECTION SECTION -->
            
            <div id="cart-checkout-footer" class="mt-4 d-none">
                <div class="d-flex justify-content-end align-items-center p-3 bg-white rounded-3 shadow-sm">
                    <h4 class="me-4 mb-0">Total: <span id="cart-total" class="text-secondary-custom fw-bold">₹0.00</span></h4>
                    <button class="btn btn-lg btn-success" onclick="checkout()">
                        <i class="fas fa-lock me-2"></i> Proceed to Checkout
                    </button>
                </div>
            </div>
            <p id="cart-empty-message" class="text-center text-muted fw-bold p-5 rounded-3 border border-dashed">
                <i class="fas fa-frown fa-2x d-block mb-3"></i> Your cart is empty. <a href="#" onclick="showPage('shop')">Start shopping now!</a>
            </p>
        </div>
        <!-- END CART PAGE -->
        
        <!-- 6. ORDER CONFIRMATION PAGE -->
        <div id="confirmation" class="page-section d-none">
            <div class="text-center p-5 bg-white rounded-4 shadow-lg">
                <i class="fas fa-check-circle fa-5x text-success mb-4"></i>
                <h2 class="section-header mb-3 text-success">Order Placed Successfully!</h2>
                <p class="lead">Thank you for shopping with Shree Jalaram Electronics. Your order has been placed and is being processed.</p>
                <div class="p-3 my-4 bg-light rounded-3 d-inline-block">
                    <h4 class="mb-0 text-dark">Dummy Order ID: <span id="order-id" class="text-primary fw-bold"></span></h4>
                </div>
                <p class="text-muted">Since this is a high-level demo, this is a simulated order. For a live system, payment gateway integration and backend processing would be required.</p>
                <a href="#" onclick="showPage('home')" class="btn btn-lg btn-primary-custom mt-3">Back to Home</a>
            </div>
        </div>
        <!-- END ORDER CONFIRMATION PAGE -->

        <!-- 7. ADMIN PANEL PAGE -->
        <div id="admin" class="page-section d-none">
            <h2 class="section-header">Admin Panel Access</h2>
            <div id="admin-login-form" class="col-lg-5 col-md-8 mx-auto p-4 bg-white rounded-4 shadow-lg">
                <h4 class="text-center mb-4 text-dark">Admin Login</h4>
                <div class="mb-3">
                    <label for="adminEmail" class="form-label">Email (Hint: admin@sje.com)</label>
                    <input type="email" class="form-control rounded-pill" id="adminEmail" value="admin@sje.com">
                </div>
                <div class="mb-3">
                    <label for="adminPassword" class="form-label">Password (Hint: pass123)</label>
                    <input type="password" class="form-control rounded-pill" id="adminPassword" value="pass123">
                </div>
                <div id="admin-login-error" class="alert alert-danger d-none" role="alert">Invalid credentials.</div>
                <button class="btn btn-primary-custom w-100 rounded-pill" onclick="adminLogin()">Login</button>
                <p class="text-center text-muted mt-3 small">Note: This is a static login for demo purposes only. Real admin systems require a secure backend.</p>
            </div>

            <div id="admin-dashboard" class="d-none">
                <h3 class="text-center text-secondary-custom mb-4">Welcome, Admin Rakesh Parekh</h3>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card card-custom p-3">
                            <h5 class="card-title text-dark"><i class="fas fa-truck-moving me-2"></i> Orders Management</h5>
                            <p>Order ID **SL-2025-543210** - **Completed**</p>
                            <p>Order ID **SL-2025-789012** - **Processing**</p>
                            <button class="btn btn-sm btn-outline-primary mt-2" onclick="showAdminOrders()">View All Orders</button>
                        </div>
                    </div>
                    <!-- NEW SERVICE REQUESTS CARD -->
                    <div class="col-md-4">
                        <div class="card card-custom p-3">
                            <h5 class="card-title text-dark"><i class="fas fa-tools me-2"></i> Service Requests</h5>
                            <p>New Requests: <span id="admin-request-count" class="fw-bold text-danger">0</span></p>
                            <button class="btn btn-sm btn-outline-warning mt-2" onclick="showAdminServiceRequests()"><i class="fas fa-list me-1"></i> View All Requests</button>
                        </div>
                    </div>
                    <!-- END NEW SERVICE REQUESTS CARD -->
                    <div class="col-md-4">
                        <div class="card card-custom p-3">
                            <h5 class="card-title text-dark"><i class="fas fa-cogs me-2"></i> Product Management</h5>
                            <p>Total Products: <span id="admin-product-count">0</span></p>
                            <p>New Remotes: 150 in stock</p>
                            <button class="btn btn-sm btn-outline-secondary mt-2" onclick="showAdminProductManager()">Manage Products</button>
                        </div>
                    </div>
                </div>
                <button class="btn btn-danger-custom mt-4" onclick="adminLogout()">Logout</button>
            </div>
            
            <!-- ADMIN ORDERS SECTION -->
            <div id="admin-orders-list" class="d-none mt-5">
                <button class="btn btn-sm btn-outline-secondary mb-3" onclick="showAdminDashboard()"><i class="fas fa-arrow-left me-2"></i> Back to Dashboard</button>
                <h3 class="text-secondary-custom mb-4">All Customer Orders</h3>
                <div id="orders-table-container">
                    <!-- Orders will be rendered here by JavaScript -->
                </div>
            </div>
            <!-- END ADMIN ORDERS SECTION -->

            <!-- NEW ADMIN SERVICE REQUESTS SECTION -->
            <div id="admin-service-requests" class="d-none mt-5">
                <button class="btn btn-sm btn-outline-secondary mb-3" onclick="showAdminDashboard()"><i class="fas fa-arrow-left me-2"></i> Back to Dashboard</button>
                <h3 class="text-warning fw-bold mb-4">In-Home Service Requests</h3>
                <div id="requests-table-container">
                    <!-- Requests will be rendered here by JavaScript -->
                </div>
            </div>
            <!-- END NEW ADMIN SERVICE REQUESTS SECTION -->

            <!-- NEW ADMIN PRODUCT MANAGER SECTION -->
            <div id="admin-product-manager" class="d-none mt-5">
                <button class="btn btn-sm btn-outline-secondary mb-3" onclick="showAdminDashboard()"><i class="fas fa-arrow-left me-2"></i> Back to Dashboard</button>
                <h3 class="text-primary fw-bold mb-4">Add New Product to Shop</h3>
                <!-- Form to add product -->
                <div class="card p-4 mb-5 shadow-sm">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="newProductName" placeholder="Product Name (e.g., HDMI Cable)">
                        </div>
                        <div class="col-md-3">
                            <input type="number" class="form-control" id="newProductPrice" placeholder="Price (₹)">
                        </div>
                        <!-- NEW INPUT FOR IMAGE URL -->
                        <div class="col-md-5">
                            <div class="input-group">
                                <input type="url" class="form-control" id="newProductImage" placeholder="Image URL (e.g., https://...)">
                                <button class="btn btn-primary-custom" onclick="addProduct()">Add Product</button>
                            </div>
                            <div class="form-text text-muted mt-2">
                                Tip: Use a public URL for the product photo.
                            </div>
                        </div>
                        <!-- END NEW INPUT -->
                    </div>
                </div>

                <h3 class="text-secondary-custom mb-4">Current Shop Products (Manage)</h3>
                <div id="current-products-list" class="row g-3">
                    <!-- Current products will be rendered here -->
                </div>
            </div>
            <!-- END NEW ADMIN PRODUCT MANAGER SECTION -->

        </div>
        <!-- END ADMIN PANEL PAGE -->
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-1">&copy; 2025 Shree Jalaram Electronics. All rights reserved.</p>
            <p class="small mb-0">Contact: <a href="tel:9428424115" class="text-secondary text-decoration-none fw-bold">9428424115</a> | Visit Us Today!</p>
            
            <!-- DISCREET ADMIN ACCESS POINT - NOW SUBTLY HIDDEN WITH DARK COLOR -->
            <p class="small mt-1 mb-0">
                <a href="#" class="text-decoration-none" style="color: #303030 !important;" onclick="showPage('admin')">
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
    
    <script>
        // --- GLOBAL DATA & CONSTANTS ---
        const INITIAL_PRODUCTS = [
            // Dummy image URLs are defined here using placehold.co
            { id: 101, name: "Universal LED TV Remote", price: 399, category: "New Remote", image: "https://placehold.co/400x300/1E40AF/FFFFFF?text=Universal+Remote" },
            { id: 102, name: "Second Hand 32' LED TV (Certified)", price: 8500, category: "Second Hand TV", image: "https://placehold.co/400x300/FBBF24/102A43?text=Refurbished+32+LED" },
            { id: 103, name: "High Power AC Remote", price: 549, category: "New Remote", image: "https://placehold.co/400x300/102A43/FFFFFF?text=Air+Conditioner+Remote" },
            { id: 104, name: "Second Hand 40' LED TV (Certified)", price: 12500, category: "Second Hand TV", image: "https://placehold.co/400x300/1E40AF/FFFFFF?text=Refurbished+40+LED" },
            { id: 105, name: "LED Ceiling Light Bulb", price: 299, category: "Lights", image: "https://placehold.co/400x300/FBBF24/102A43?text=Bright+LED+Light" },
        ];

        const DUMMY_ORDERS = [
            { id: 'SJE-ODR-543210', date: '2025-10-10', total: 8899, status: 'Completed', customer: 'Ritesh Sharma' },
            { id: 'SJE-ODR-789012', date: '2025-10-12', total: 649, status: 'Processing', customer: 'Priya Patel' },
            { id: 'SJE-ODR-112233', date: '2025-10-13', total: 12500, status: 'Shipped', customer: 'Deepak Shah' },
            { id: 'SJE-ODR-445566', date: '2025-10-14', total: 399, status: 'Cancelled', customer: 'Anjali Verma' },
        ];

        let PRODUCTS = []; // This will be initialized on DOMContentLoaded
        const DEFAULT_PRODUCT_IMAGE = "https://placehold.co/400x300/102A43/FBBF24?text=SJE+Product";


        // --- DATA PERSISTENCE HELPERS ---

        function getProducts() {
            const storedProducts = localStorage.getItem('sje_products');
            if (storedProducts) {
                return JSON.parse(storedProducts);
            }
            localStorage.setItem('sje_products', JSON.stringify(INITIAL_PRODUCTS));
            return INITIAL_PRODUCTS;
        }

        function saveProducts(products) {
            localStorage.setItem('sje_products', JSON.stringify(products));
            PRODUCTS = products;
            renderProducts(); 
            renderCurrentAdminProducts(); 
        }

        // Service Request Persistence Handlers
        function getServiceRequests() {
            const storedRequests = localStorage.getItem('sje_service_requests');
            return storedRequests ? JSON.parse(storedRequests) : [];
        }

        function saveServiceRequests(requests) {
            localStorage.setItem('sje_service_requests', JSON.stringify(requests));
            updateAdminRequestCount();
        }

        // --- PAGE NAVIGATION LOGIC (Simulating Multi-Page App) ---
        function showPage(pageId) {
            document.querySelectorAll('.page-section').forEach(section => {
                section.classList.add('d-none');
            });
            document.getElementById(pageId).classList.remove('d-none');
            
            // Update active navigation link
            document.querySelectorAll('.nav-link-custom').forEach(link => {
                link.classList.remove('active');
            });
            const activeLink = document.querySelector(`.nav-item a[onclick="showPage('${pageId}')"]`);
            if (activeLink) {
                activeLink.classList.add('active');
            }

            window.scrollTo(0, 0);

            if (pageId === 'cart') {
                renderCart();
            } else if (pageId === 'shop') {
                renderProducts();
            } else if (pageId === 'admin') {
                checkAdminStatus(); 
                showAdminDashboard();
            }
        }

        // --- E-COMMERCE LOGIC (Cart System using localStorage) ---

        function getCart() {
            const cartString = localStorage.getItem('sje_cart');
            return cartString ? JSON.parse(cartString) : [];
        }

        function saveCart(cart) {
            localStorage.setItem('sje_cart', JSON.stringify(cart));
            updateCartCount();
        }

        function updateCartCount() {
            const cart = getCart();
            const count = cart.reduce((total, item) => total + item.quantity, 0);
            document.getElementById('cart-count').textContent = count;
        }

        function addToCart(productId) {
            const product = PRODUCTS.find(p => p.id === productId);
            if (!product) return;

            const cart = getCart();
            const existingItem = cart.find(item => item.id === productId);

            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    quantity: 1
                });
            }

            saveCart(cart);
            alertUser('success', `${product.name} added to cart!`);
        }

        function renderProducts() {
            const productList = document.getElementById('product-list');
            productList.innerHTML = ''; 

            PRODUCTS.forEach(product => {
                const imageUrl = product.image || DEFAULT_PRODUCT_IMAGE;

                const productCard = `
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                        <div class="card card-custom h-100">
                            <img src="${imageUrl}" class="card-img-top p-3 rounded-t-4" alt="${product.name}" onerror="this.onerror=null;this.src='https://placehold.co/400x300/CCCCCC/000000?text=Image+Error'">
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-secondary-custom text-dark mb-2 align-self-start">${product.category || 'General'}</span>
                                <h5 class="card-title fw-bold text-dark">${product.name}</h5>
                                <p class="card-text text-primary fw-bold mt-auto fs-4">₹${product.price.toLocaleString('en-IN')}</p>
                                <button class="btn btn-primary-custom w-100 mt-2" onclick="addToCart(${product.id})">
                                    <i class="fas fa-cart-plus me-2"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                productList.innerHTML += productCard;
            });
        }

        function renderCart() {
            const cart = getCart();
            const cartContent = document.getElementById('cart-content');
            const checkoutFooter = document.getElementById('cart-checkout-footer');
            const emptyMessage = document.getElementById('cart-empty-message');
            const paymentOptions = document.getElementById('payment-options');
            const deliveryOptions = document.getElementById('delivery-options');
            let total = 0;

            if (cart.length === 0) {
                cartContent.innerHTML = '';
                checkoutFooter.classList.add('d-none');
                paymentOptions.classList.add('d-none'); 
                deliveryOptions.classList.add('d-none'); 
                emptyMessage.classList.remove('d-none');
                return;
            }

            emptyMessage.classList.add('d-none');
            checkoutFooter.classList.remove('d-none');
            paymentOptions.classList.remove('d-none');
            deliveryOptions.classList.remove('d-none');


            let html = `
                <table class="table table-hover align-middle bg-white rounded-3 shadow-sm">
                    <thead>
                        <tr class="table-primary">
                            <th scope="col">Product</th>
                            <th scope="col" class="text-center">Price</th>
                            <th scope="col" class="text-center">Quantity</th>
                            <th scope="col" class="text-end">Subtotal</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            cart.forEach((item, index) => {
                const itemSubtotal = item.price * item.quantity;
                total += itemSubtotal;
                html += `
                    <tr>
                        <td>${item.name}</td>
                        <td class="text-center">₹${item.price.toLocaleString('en-IN')}</td>
                        <td class="text-center">
                            <input type="number" value="${item.quantity}" min="1" class="form-control form-control-sm d-inline-block" style="width: 80px;" onchange="updateQuantity(${item.id}, this.value)">
                        </td>
                        <td class="text-end fw-bold text-primary">₹${itemSubtotal.toLocaleString('en-IN')}</td>
                        <td>
                            <button class="btn btn-sm btn-danger rounded-pill" onclick="removeFromCart(${item.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            html += `
                    </tbody>
                </table>
            `;

            cartContent.innerHTML = html;
            document.getElementById('cart-total').textContent = `₹${total.toLocaleString('en-IN')}`;
        }

        function updateQuantity(productId, quantity) {
            let cart = getCart();
            let newQuantity = parseInt(quantity);
            
            if (newQuantity < 1 || isNaN(newQuantity)) {
                newQuantity = 1;
            }

            const itemIndex = cart.findIndex(item => item.id === productId);
            if (itemIndex > -1) {
                cart[itemIndex].quantity = newQuantity;
                saveCart(cart);
                renderCart();
            }
        }

        function removeFromCart(productId) {
            let cart = getCart();
            cart = cart.filter(item => item.id !== productId);
            saveCart(cart);
            renderCart();
            alertUser('info', 'Item removed from cart.');
        }


        function completeOrder(paymentMethod) {
            const randomId = Math.floor(100000 + Math.random() * 900000);
            const orderId = `SJE-ODR-${randomId}`;

            document.getElementById('order-id').textContent = orderId;

            localStorage.removeItem('sje_cart');
            updateCartCount();
            
            showPage('confirmation');
            
            alertUser('success', `Order placed successfully! Payment Method: ${paymentMethod}`);
        }


        function checkout() {
            const cart = getCart();
            if (cart.length === 0) {
                alertUser('warning', 'Your cart is empty. Cannot checkout.');
                return;
            }

            const deliveryCity = document.getElementById('deliveryCity').value.trim();
            if (deliveryCity.toLowerCase() !== 'vadodara') {
                alertUser('danger', 'We currently only accept orders for delivery in **Vadodara**.');
                return;
            }


            const selectedMethod = document.querySelector('input[name="paymentMethod"]:checked').value;
            const checkoutButton = document.querySelector('#cart-checkout-footer .btn-lg.btn-success');
            
            checkoutButton.disabled = true;

            if (selectedMethod === 'cod') {
                completeOrder('Cash on Delivery (COD)');
                checkoutButton.disabled = false;
            } else if (selectedMethod === 'online') {
                
                alertUser('info', 'Simulating Online Payment processing... Please wait 2 seconds.');

                setTimeout(() => {
                    checkoutButton.disabled = false;
                    completeOrder('Online Payment (Simulated)');
                }, 2000);
            }
        }

        // --- SERVICE REQUEST LOGIC ---

        function submitServiceRequest() {
            const form = document.getElementById('serviceRequestForm');
            const customerName = document.getElementById('customerName').value.trim();
            const customerPhone = document.getElementById('customerPhone').value.trim();
            const customerAddress = document.getElementById('customerAddress').value.trim();
            const productIssue = document.getElementById('productIssue').value.trim();
            const availableDateTime = document.getElementById('availableDateTime').value;

            if (!form.checkValidity()) {
                alertUser('warning', 'Please fill in all required fields.');
                form.classList.add('was-validated'); // Show Bootstrap validation feedback
                return;
            }
            form.classList.remove('was-validated');


            const requests = getServiceRequests();
            const requestId = `SJE-SR-${String(requests.length + 1).padStart(4, '0')}`;

            const newRequest = {
                id: requestId,
                name: customerName,
                phone: customerPhone,
                address: customerAddress,
                issue: productIssue,
                date: new Date().toLocaleDateString('en-IN'),
                available: availableDateTime ? new Date(availableDateTime).toLocaleString('en-IN') : 'Anytime',
                status: 'New'
            };

            requests.push(newRequest);
            saveServiceRequests(requests);
            
            // Close the modal (requires Bootstrap JS function)
            const modalElement = document.getElementById('serviceRequestModal');
            const modal = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
            modal.hide();

            // Reset form for next submission
            form.reset();

            alertUser('success', `Service Request ${requestId} submitted! We will call you soon.`);
        }

        // --- ADMIN PANEL LOGIC ---

        function adminLogin() {
            const email = document.getElementById('adminEmail').value;
            const password = document.getElementById('adminPassword').value;
            const errorDiv = document.getElementById('admin-login-error');

            if (email === 'admin@sje.com' && password === 'pass123') {
                errorDiv.classList.add('d-none');
                localStorage.setItem('sje_admin_logged_in', 'true');
                showAdminDashboard();
            } else {
                errorDiv.classList.remove('d-none');
            }
        }

        function adminLogout() {
            localStorage.removeItem('sje_admin_logged_in');
            document.getElementById('admin-dashboard').classList.add('d-none');
            document.getElementById('admin-orders-list').classList.add('d-none');
            document.getElementById('admin-product-manager').classList.add('d-none');
            document.getElementById('admin-service-requests').classList.add('d-none'); // Hide new section
            document.getElementById('admin-login-form').classList.remove('d-none');
            document.getElementById('admin-login-error').classList.add('d-none');
            alertUser('info', 'Logged out from Admin Panel.');
        }

        function checkAdminStatus() {
            const isLoggedIn = localStorage.getItem('sje_admin_logged_in') === 'true';
            if (isLoggedIn) {
                showAdminDashboard();
            } else {
                document.getElementById('admin-login-form').classList.remove('d-none');
                document.getElementById('admin-dashboard').classList.add('d-none');
                document.getElementById('admin-orders-list').classList.add('d-none');
                document.getElementById('admin-product-manager').classList.add('d-none');
                document.getElementById('admin-service-requests').classList.add('d-none');
            }
        }

        function updateAdminRequestCount() {
            const requests = getServiceRequests();
            const newRequests = requests.filter(req => req.status === 'New').length;
            document.getElementById('admin-request-count').textContent = newRequests;
            document.getElementById('admin-request-count').classList.toggle('text-danger', newRequests > 0);
        }

        function showAdminDashboard() {
            document.getElementById('admin-login-form').classList.add('d-none');
            document.getElementById('admin-dashboard').classList.remove('d-none');
            document.getElementById('admin-orders-list').classList.add('d-none');
            document.getElementById('admin-product-manager').classList.add('d-none');
            document.getElementById('admin-service-requests').classList.add('d-none');
            
            document.getElementById('admin-product-count').textContent = PRODUCTS.length;
            updateAdminRequestCount();
        }
        
        // --- ADMIN ORDERS ---
        function showAdminOrders() {
            document.getElementById('admin-dashboard').classList.add('d-none');
            document.getElementById('admin-product-manager').classList.add('d-none');
            document.getElementById('admin-service-requests').classList.add('d-none');
            document.getElementById('admin-orders-list').classList.remove('d-none');
            renderAdminOrders();
        }

        function renderAdminOrders() {
            const ordersContainer = document.getElementById('orders-table-container');
            let html = `
                <table class="table table-hover align-middle bg-white rounded-3 shadow-sm">
                    <thead class="table-dark">
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th class="text-end">Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            DUMMY_ORDERS.forEach(order => {
                let statusClass = '';
                if (order.status === 'Completed') statusClass = 'bg-success';
                else if (order.status === 'Processing') statusClass = 'bg-warning text-dark';
                else if (order.status === 'Shipped') statusClass = 'bg-primary';
                else if (order.status === 'Cancelled') statusClass = 'bg-danger';

                html += `
                    <tr>
                        <td><span class="fw-bold text-primary">${order.id}</span></td>
                        <td>${order.customer}</td>
                        <td>${order.date}</td>
                        <td class="text-end fw-bold">₹${order.total.toLocaleString('en-IN')}</td>
                        <td><span class="badge ${statusClass}">${order.status}</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-info" onclick="alertUser('info', 'Viewing details for ${order.id}')">View</button>
                            <button class="btn btn-sm btn-outline-success" onclick="alertUser('success', 'Marking ${order.id} as Complete')">Complete</button>
                        </td>
                    </tr>
                `;
            });

            html += `
                    </tbody>
                </table>
            `;
            ordersContainer.innerHTML = html;
        }

        // --- ADMIN SERVICE REQUESTS ---
        function showAdminServiceRequests() {
            document.getElementById('admin-dashboard').classList.add('d-none');
            document.getElementById('admin-orders-list').classList.add('d-none');
            document.getElementById('admin-product-manager').classList.add('d-none');
            document.getElementById('admin-service-requests').classList.remove('d-none');
            renderAdminServiceRequests();
        }

        function renderAdminServiceRequests() {
            const requests = getServiceRequests();
            const requestsContainer = document.getElementById('requests-table-container');
            
            if (requests.length === 0) {
                requestsContainer.innerHTML = '<div class="alert alert-info text-center">No service requests currently pending.</div>';
                return;
            }

            let html = `
                <table class="table table-hover align-middle bg-white rounded-3 shadow-sm">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name / Phone</th>
                            <th>Product Issue</th>
                            <th>Available Date/Time</th>
                            <th>Address</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            requests.forEach((req, index) => {
                let statusClass = req.status === 'New' ? 'bg-danger' : 'bg-success';

                html += `
                    <tr>
                        <td><span class="fw-bold text-secondary">${req.id}</span></td>
                        <td>${req.name}<br><small class="text-muted">${req.phone}</small></td>
                        <td>${req.issue}</td>
                        <td>${req.available}</td>
                        <td><small>${req.address}</small></td>
                        <td><span class="badge ${statusClass}" onclick="toggleRequestStatus(${index})">${req.status}</span></td>
                    </tr>
                `;
            });

            html += `
                    </tbody>
                </table>
            `;
            requestsContainer.innerHTML = html;
        }

        // Dummy function to allow admin to change status by clicking
        function toggleRequestStatus(index) {
            const requests = getServiceRequests();
            if (requests[index].status === 'New') {
                requests[index].status = 'Scheduled';
                alertUser('info', `Request ${requests[index].id} marked as Scheduled.`);
            } else {
                requests[index].status = 'New';
                alertUser('warning', `Request ${requests[index].id} marked as New.`);
            }
            saveServiceRequests(requests);
            renderAdminServiceRequests();
        }


        // --- ADMIN PRODUCT MANAGEMENT ---
        function showAdminProductManager() {
            document.getElementById('admin-dashboard').classList.add('d-none');
            document.getElementById('admin-orders-list').classList.add('d-none');
            document.getElementById('admin-service-requests').classList.add('d-none');
            document.getElementById('admin-product-manager').classList.remove('d-none');
            renderCurrentAdminProducts();
        }

        function addProduct() {
            const name = document.getElementById('newProductName').value.trim();
            const price = parseFloat(document.getElementById('newProductPrice').value);
            const image = document.getElementById('newProductImage').value.trim();

            if (!name || isNaN(price) || price <= 0) {
                alertUser('warning', 'Please enter a valid product name and price.');
                return;
            }

            const finalImage = image || `https://placehold.co/400x300/102A43/FBBF24?text=${encodeURIComponent(name.substring(0, 15))}`;

            const newProduct = {
                id: Date.now(),
                name: name,
                price: price,
                category: "New (Admin Added)",
                image: finalImage
            };

            const updatedProducts = [...PRODUCTS, newProduct];
            saveProducts(updatedProducts);
            
            document.getElementById('newProductName').value = '';
            document.getElementById('newProductPrice').value = '';
            document.getElementById('newProductImage').value = '';

            alertUser('success', `${name} added successfully!`);
            showAdminProductManager();
        }

        function renderCurrentAdminProducts() {
            const productsContainer = document.getElementById('current-products-list');
            productsContainer.innerHTML = '';
            
            if (PRODUCTS.length === 0) {
                productsContainer.innerHTML = '<p class="text-muted p-3">No products found. Add one above!</p>';
                return;
            }

            PRODUCTS.forEach(product => {
                const imageUrl = product.image || DEFAULT_PRODUCT_IMAGE;

                const productCard = `
                    <div class="col-lg-4 col-md-6">
                        <div class="card p-3 border-dark d-flex flex-row align-items-center">
                            <img src="${imageUrl}" class="rounded-3 me-3" style="width: 50px; height: 50px; object-fit: cover;" onerror="this.onerror=null;this.src='https://placehold.co/50x50/CCCCCC/000000?text=?'" alt="${product.name} thumbnail">
                            <div>
                                <h5 class="fw-bold text-dark mb-0">${product.name}</h5>
                                <p class="mb-0">Price: <span class="text-primary fw-bold">₹${product.price.toLocaleString('en-IN')}</span></p>
                                <p class="small text-muted mb-0">ID: ${product.id}</p>
                            </div>
                        </div>
                    </div>
                `;
                productsContainer.innerHTML += productCard;
            });
            document.getElementById('admin-product-count').textContent = PRODUCTS.length;
        }


        // --- UTILITY: Custom Modal Alert (Replaces window.alert) ---
        function alertUser(type, message) {
            console.log(`[${type.toUpperCase()}] ${message}`);

            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type === 'success' ? 'success' : type === 'danger' ? 'danger' : 'warning'} alert-dismissible fade show fixed-top mt-3 mx-auto shadow-lg`;
            alertDiv.style.maxWidth = '300px';
            alertDiv.style.zIndex = '1050';
            alertDiv.innerHTML = `
                <strong>${type.charAt(0).toUpperCase() + type.slice(1)}!</strong> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            document.body.appendChild(alertDiv);
            
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alertDiv);
                bsAlert.close();
            }, 3000);
        }

        // --- INITIALIZATION ---
        document.addEventListener('DOMContentLoaded', () => {
            PRODUCTS = getProducts(); 
            
            updateCartCount();
            renderProducts(); 
            updateAdminRequestCount();
            checkAdminStatus(); 

            showPage('home');
        });
    </script>
</body>
</html>
