<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Product Management - Shree Jalaram Electronics</title>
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

        /* Form Styles */
        .form-section {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
            margin-bottom: 2rem;
        }

        .form-section h3 {
            color: var(--admin-dark);
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
        }

        .form-section h3 i {
            color: var(--admin-primary);
            margin-right: 0.75rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 2fr 2fr;
            gap: 1rem;
            align-items: end;
        }

        .form-input {
            background: #f8fafc;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--admin-primary);
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
            background: white;
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        .btn-add-product {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-add-product:hover {
            background: linear-gradient(135deg, #059669, #047857);
            transform: translateY(-2px);
            color: white;
        }

        /* Products Grid */
        .products-section h3 {
            color: var(--admin-dark);
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
        }

        .products-section h3 i {
            color: var(--admin-primary);
            margin-right: 0.75rem;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
        }

        .product-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }

        .product-image {
            height: 200px;
            overflow: hidden;
            position: relative;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }

        .product-content {
            padding: 1.5rem;
        }

        .product-title {
            color: var(--admin-dark);
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-category {
            color: #6b7280;
            font-size: 0.9rem;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
        }

        .product-category i {
            color: var(--admin-secondary);
            margin-right: 0.5rem;
        }

        .product-price {
            color: var(--admin-primary);
            font-weight: 800;
            font-size: 1.25rem;
            margin-bottom: 1rem;
        }

        .product-actions {
            display: flex;
            gap: 0.75rem;
        }

        .btn-edit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-edit:hover {
            background: linear-gradient(135deg, #d97706, #b45309);
            transform: translateY(-2px);
            color: white;
        }

        .btn-delete {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            transform: translateY(-2px);
            color: white;
        }

        /* Alert Styles */
        .alert-custom {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.2);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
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

            .form-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .product-actions {
                flex-direction: column;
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

        .product-card {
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
            <a href="{{ route('admin.categories') }}" class="menu-item">
                <i class="fas fa-tags"></i>
                Categories
            </a>
            <a href="{{ route('admin.products') }}" class="menu-item active">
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
            <a href="{{ route('admin.analytics') }}" class="menu-item">
                <i class="fas fa-chart-line"></i>
                Analytics
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <h1><i class="fas fa-box me-2"></i>Product Management</h1>
        </div>

        <div class="content-wrapper">
            <!-- Add Product Form -->
            <div class="form-section">
                <h3><i class="fas fa-plus-circle"></i>Add New Product</h3>
                <form method="POST" action="{{ route('admin.products.add') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-grid">
                        <input type="text" class="form-input" name="name" placeholder="Product Name" required>
                        <input type="number" class="form-input" name="price" placeholder="Price (₹)" step="0.01" min="0" required>
                        <select class="form-input" name="category_id" required>
                            <option value="">Select Category</option>
                            @foreach(\App\Models\Category::all() as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <div style="display: flex; gap: 0.5rem;">
                            <input type="file" class="form-input" name="image" accept="image/*" style="flex: 1;">
                            <button type="submit" class="btn-add-product">
                                <i class="fas fa-plus"></i>
                                Add Product
                            </button>
                        </div>
                    </div>
                    <small style="color: #6b7280; margin-top: 0.5rem; display: block;">Upload product image (optional)</small>
                </form>
            </div>

            <!-- Success Alert -->
            @if(session('success'))
            <div class="alert alert-custom alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <!-- Products Section -->
            <div class="products-section">
                <h3><i class="fas fa-store"></i>Current Shop Products</h3>
                @if($products->count() > 0)
                <div class="products-grid">
                    @foreach($products as $product)
                    <div class="product-card">
                        <div class="product-image">
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" onerror="this.src='https://placehold.co/400x300/CCCCCC/000000?text=Image+Error'">
                        </div>
                        <div class="product-content">
                            <h4 class="product-title">{{ $product->name }}</h4>
                            <div class="product-category">
                                <i class="fas fa-tag"></i>{{ $product->category->name ?? 'Uncategorized' }}
                            </div>
                            <div class="product-price">₹{{ number_format($product->price, 2) }}</div>
                            <div class="product-actions">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-edit">
                                    <i class="fas fa-edit"></i>
                                    Edit
                                </a>
                                <button type="button" class="btn-delete" onclick="showDeleteAlert('{{ $product->name }}', '{{ route('admin.products.delete', $product->id) }}')">
                                    <i class="fas fa-trash"></i>
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <h4>No products found</h4>
                    <p>Add your first product using the form above!</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    function showDeleteAlert(productName, deleteUrl) {
        // Create modal HTML
        const modalHtml = `
            <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
                        <div class="modal-header" style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border: none; border-radius: 16px 16px 0 0;">
                            <h5 class="modal-title" id="deleteModalLabel">
                                <i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body" style="padding: 2rem; text-align: center;">
                            <div style="font-size: 4rem; color: #ef4444; margin-bottom: 1rem;">
                                <i class="fas fa-trash-alt"></i>
                            </div>
                            <h6 style="color: var(--admin-dark); margin-bottom: 1rem;">Are you sure you want to delete this product?</h6>
                            <p style="color: #6b7280; margin-bottom: 0;">
                                <strong>"${productName}"</strong><br>
                                This action cannot be undone.
                            </p>
                        </div>
                        <div class="modal-footer" style="border: none; padding: 1.5rem 2rem; justify-content: center; gap: 1rem;">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="padding: 0.75rem 2rem; border-radius: 8px; font-weight: 600;">
                                <i class="fas fa-times me-2"></i>Cancel
                            </button>
                            <form method="POST" action="${deleteUrl}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border: none; padding: 0.75rem 2rem; border-radius: 8px; font-weight: 600;">
                                    <i class="fas fa-trash me-2"></i>Delete Product
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Remove existing modal if present
        const existingModal = document.getElementById('deleteModal');
        if (existingModal) {
            existingModal.remove();
        }

        // Add modal to body
        document.body.insertAdjacentHTML('beforeend', modalHtml);

        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();

        // Clean up modal after hiding
        document.getElementById('deleteModal').addEventListener('hidden.bs.modal', function() {
            this.remove();
        });
    }
    </script>
</body>
</html>
