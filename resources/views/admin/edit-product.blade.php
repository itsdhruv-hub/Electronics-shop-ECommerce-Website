@extends('layouts.app')

@section('title', 'Edit Product - Shree Jalaram Electronics')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        min-height: 100vh;
    }
    .form-container {
        background: rgba(255,255,255,0.95);
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    .btn-update {
        background: linear-gradient(45deg, #f59e0b, #d97706);
        border: none;
        border-radius: 25px;
        color: white;
        transition: all 0.3s ease;
    }
    .btn-update:hover {
        background: linear-gradient(45deg, #d97706, #b45309);
        transform: translateY(-2px);
        color: white;
    }
    .btn-back {
        background: linear-gradient(45deg, #6b7280, #4b5563);
        border: none;
        border-radius: 25px;
        color: white;
        transition: all 0.3s ease;
    }
    .btn-back:hover {
        background: linear-gradient(45deg, #4b5563, #374151);
        transform: translateY(-2px);
        color: white;
    }
    .form-control {
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
    }
    .form-control:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    }
</style>
<div class="container mt-5">
    <a href="{{ route('admin.products') }}" class="btn btn-back mb-4 px-4 py-2"><i class="fas fa-arrow-left me-2"></i> Back to Products</a>
    <h3 class="text-center text-white mb-5 fw-bold"><i class="fas fa-edit me-2"></i>Edit Product</h3>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-container p-4">
                <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">Product Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ $product->name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="price" class="form-label fw-semibold">Price (₹)</label>
                            <input type="number" class="form-control" id="price" name="price" value="{{ $product->price }}" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-6">
                            <label for="category_id" class="form-label fw-semibold">Category</label>
                            <select class="form-control" id="category_id" name="category_id" required>
                                <option value="">Select Category</option>
                                @foreach(\App\Models\Category::all() as $category)
                                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="image" class="form-label fw-semibold">Product Image</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <small class="text-muted">Leave empty to keep current image</small>
                            @if($product->image)
                                <div class="mt-2">
                                    <img src="{{ $product->image }}" alt="Current image" style="max-width: 100px; max-height: 100px; object-fit: cover;">
                                </div>
                            @endif
                        </div>
                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn btn-update px-5 py-2"><i class="fas fa-save me-2"></i>Update Product</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
