<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Orders - Shree Jalaram Electronics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --admin-primary: #1e40af;
            --admin-secondary: #f59e0b;
            --admin-dark: #0f172a;
            --admin-light: #f8fafc;
            --admin-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--admin-light);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            height: 100vh;
            background: var(--admin-dark);
            color: white;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            background: var(--admin-gradient);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header h4 {
            color: white;
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .sidebar-header p {
            color: rgba(255,255,255,0.8);
            font-size: 0.9rem;
            margin: 0;
        }

        .sidebar-menu {
            padding: 1rem 0;
        }

        .menu-item {
            display: block;
            padding: 1rem 1.5rem;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            position: relative;
        }

        .menu-item:hover, .menu-item.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: var(--admin-secondary);
            text-decoration: none;
        }

        .menu-item i {
            width: 20px;
            margin-right: 1rem;
            text-align: center;
        }

        .menu-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: var(--admin-secondary);
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            min-height: 100vh;
            background: var(--admin-light);
        }

        .top-bar {
            background: white;
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-bottom: 1px solid #e5e7eb;
        }

        .top-bar h1 {
            color: var(--admin-dark);
            font-weight: 700;
            font-size: 1.5rem;
            margin: 0;
        }

        .content-wrapper {
            padding: 2rem;
        }

        /* Table Styles */
        .table-section {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
        }

        .table-section h3 {
            color: var(--admin-dark);
            font-weight: 700;
            margin-bottom: 1.5rem;
            padding: 2rem 2rem 0 2rem;
            display: flex;
            align-items: center;
        }

        .table-section h3 i {
            color: var(--admin-primary);
            margin-right: 0.75rem;
        }

        .table-container {
            padding: 0 2rem 2rem 2rem;
        }

        .modern-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .modern-table thead th {
            background: var(--admin-gradient);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.8rem;
            padding: 1rem 1.5rem;
            border: none;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .modern-table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #e5e7eb;
        }

        .modern-table tbody tr:hover {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .modern-table tbody td {
            padding: 1rem 1.5rem;
            vertical-align: middle;
            border: none;
        }

        .order-id {
            font-weight: 700;
            color: var(--admin-primary);
            font-size: 0.9rem;
        }

        .customer-name {
            font-weight: 600;
            color: var(--admin-dark);
        }

        .order-date {
            color: #6b7280;
            font-size: 0.9rem;
        }

        .order-total {
            font-weight: 700;
            color: var(--admin-primary);
            font-size: 1.1rem;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-processing {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: white;
        }

        .status-completed {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .status-pending {
            background: linear-gradient(135deg, #f87171, #ef4444);
            color: white;
        }

        .payment-method {
            background: #f1f5f9;
            color: var(--admin-dark);
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .address-cell {
            max-width: 200px;
            color: #6b7280;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #6b7280;
        }

        .empty-state i {
            font-size: 4rem;
            color: #d1d5db;
            margin-bottom: 1rem;
        }

        .empty-state h4 {
            color: var(--admin-dark);
            margin-bottom: 0.5rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }

            .table-container {
                padding: 0 1rem 1rem 1rem;
            }

            .modern-table {
                font-size: 0.8rem;
            }

            .modern-table thead th,
            .modern-table tbody td {
                padding: 0.75rem 1rem;
            }

            .address-cell {
                max-width: 150px;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .table-section {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h4><i class="fas fa-cogs me-2"></i>Admin Panel</h4>
            <p>Shree Jalaram Electronics</p>
        </div>
        <nav class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}" class="menu-item">
                <i class="fas fa-tachometer-alt"></i>
                Dashboard
            </a>
            <a href="{{ route('admin.products') }}" class="menu-item">
                <i class="fas fa-box"></i>
                Products
            </a>
            <a href="{{ route('admin.orders') }}" class="menu-item active">
                <i class="fas fa-shopping-cart"></i>
                Orders
            </a>
            <a href="{{ route('admin.requests') }}" class="menu-item">
                <i class="fas fa-tools"></i>
                Service Requests
            </a>
            <a href="{{ route('admin.analytics') }}" class="menu-item">
                <i class="fas fa-chart-line"></i>
                Analytics
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <h1><i class="fas fa-shopping-cart me-2"></i>Order Management</h1>
        </div>

        <div class="content-wrapper">
            <div class="table-section">
                <h3><i class="fas fa-list"></i>All Customer Orders</h3>
                <div class="table-container">
                    @if($orders->count() > 0)
                    <div class="table-responsive">
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag me-2"></i>Order ID</th>
                                    <th><i class="fas fa-calendar me-2"></i>Date</th>
                                    <th><i class="fas fa-user me-2"></i>Customer</th>
                                    <th><i class="fas fa-phone me-2"></i>Phone</th>
                                    <th><i class="fas fa-map-marker-alt me-2"></i>Address</th>
                                    <th><i class="fas fa-rupee-sign me-2"></i>Total</th>
                                    <th><i class="fas fa-info-circle me-2"></i>Status</th>
                                    <th><i class="fas fa-credit-card me-2"></i>Payment</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                <tr>
                                    <td>
                                        <span class="order-id">{{ $order->order_id }}</span>
                                    </td>
                                    <td>
                                        <span class="order-date">{{ \Carbon\Carbon::parse($order->date)->format('d M Y') }}</span>
                                    </td>
                                    <td>
                                        <span class="customer-name">{{ $order->customer_name }}</span>
                                    </td>
                                    <td>{{ $order->customer_phone }}</td>
                                    <td class="address-cell">{{ Str::limit($order->customer_address, 30) }}</td>
                                    <td>
                                        <span class="order-total">₹{{ number_format($order->total, 2) }}</span>
                                    </td>
                                    <td>
                                        <span class="status-badge status-{{ strtolower($order->status) }}">
                                            <i class="fas fa-circle"></i>{{ $order->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="payment-method">{{ $order->payment_method }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="empty-state">
                        <i class="fas fa-shopping-cart"></i>
                        <h4>No orders found</h4>
                        <p>No customer orders have been placed yet.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
