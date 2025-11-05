<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Analytics - Shree Jalaram Electronics</title>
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

        /* Analytics Cards */
        .analytics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .analytics-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .analytics-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--admin-gradient);
        }

        .analytics-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }

        .analytics-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .analytics-sales .analytics-icon {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .analytics-services .analytics-icon {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        .analytics-profit .analytics-icon {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
        }

        .analytics-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--admin-dark);
            margin-bottom: 0.5rem;
            background: var(--admin-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .analytics-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--admin-dark);
            margin-bottom: 0.5rem;
        }

        .analytics-description {
            color: #6b7280;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }

        .analytics-period {
            background: #f3f4f6;
            color: var(--admin-dark);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
        }

        /* Chart Container */
        .chart-section {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
            margin-top: 2rem;
        }

        .chart-section h3 {
            color: var(--admin-dark);
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
        }

        .chart-section h3 i {
            color: var(--admin-primary);
            margin-right: 0.75rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }

            .analytics-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .analytics-card {
                padding: 1.5rem;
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

        .analytics-card {
            animation: fadeInUp 0.6s ease-out;
        }

        .analytics-card:nth-child(1) { animation-delay: 0.1s; }
        .analytics-card:nth-child(2) { animation-delay: 0.2s; }
        .analytics-card:nth-child(3) { animation-delay: 0.3s; }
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
            <a href="{{ route('admin.orders') }}" class="menu-item">
                <i class="fas fa-shopping-cart"></i>
                Orders
            </a>
            <a href="{{ route('admin.requests') }}" class="menu-item">
                <i class="fas fa-tools"></i>
                Service Requests
            </a>
            <a href="{{ route('admin.analytics') }}" class="menu-item active">
                <i class="fas fa-chart-line"></i>
                Analytics
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <h1><i class="fas fa-chart-line me-2"></i>Analytics Overview</h1>
        </div>

        <div class="content-wrapper">
            <!-- Welcome Message -->
            <div class="alert alert-info border-0 rounded-3 mb-4" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #1e40af;">
                <i class="fas fa-chart-bar me-2"></i>
                <strong>Monthly Analytics Report</strong> - {{ \Carbon\Carbon::now()->format('F Y') }}
            </div>

            <!-- Analytics Grid -->
            <div class="analytics-grid">
                <div class="analytics-card analytics-sales">
                    <div class="analytics-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="analytics-number">₹{{ number_format($monthlySales, 2) }}</div>
                    <div class="analytics-title">Monthly Sales</div>
                    <div class="analytics-description">Total revenue from orders this month</div>
                    <span class="analytics-period">
                        <i class="fas fa-calendar me-1"></i>{{ \Carbon\Carbon::now()->format('M Y') }}
                    </span>
                </div>

                <div class="analytics-card analytics-services">
                    <div class="analytics-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <div class="analytics-number">{{ $monthlyServices }}</div>
                    <div class="analytics-title">Service Requests</div>
                    <div class="analytics-description">Total service requests received this month</div>
                    <span class="analytics-period">
                        <i class="fas fa-calendar me-1"></i>{{ \Carbon\Carbon::now()->format('M Y') }}
                    </span>
                </div>

                <div class="analytics-card analytics-profit">
                    <div class="analytics-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <div class="analytics-number">₹{{ number_format($monthlyProfit, 2) }}</div>
                    <div class="analytics-title">Monthly Profit</div>
                    <div class="analytics-description">Estimated profit for this month</div>
                    <span class="analytics-period">
                        <i class="fas fa-calendar me-1"></i>{{ \Carbon\Carbon::now()->format('M Y') }}
                    </span>
                </div>
            </div>

            <!-- Chart Section (Placeholder for future charts) -->
            <div class="chart-section">
                <h3><i class="fas fa-chart-bar"></i>Performance Charts</h3>
                <div class="text-center py-5">
                    <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Charts Coming Soon</h5>
                    <p class="text-muted">Detailed monthly charts and trends will be available here.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
