<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;
use App\Models\ServiceRequest;
use App\Models\Order;
use App\Models\Category;

class AdminController extends Controller
{
    public function login(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required'
            ]);

            if ($request->email === 'admin@sje.com' && $request->password === 'pass123') {
                Session::put('admin_logged_in', true);
                return redirect()->route('admin.dashboard');
            } else {
                return back()->withErrors(['credentials' => 'Invalid credentials.']);
            }
        }

        if (Session::get('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function dashboard()
    {
        if (!Session::get('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $orderCount = Order::count();
        $requestCount = ServiceRequest::where('status', 'New')->count();
        $productCount = Product::count();

        return view('admin.dashboard', compact('orderCount', 'requestCount', 'productCount'));
    }

    public function orders()
    {
        if (!Session::get('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $orders = Order::all();
        return view('admin.orders', compact('orders'));
    }

    public function requests()
    {
        if (!Session::get('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $requests = ServiceRequest::all();
        return view('admin.requests', compact('requests'));
    }

    public function analytics()
    {
        if (!Session::get('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        // Monthly sales (sum of total from orders)
        $monthlySales = Order::whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year)
                            ->sum('total');

        // Monthly services (count of service requests)
        $monthlyServices = ServiceRequest::whereMonth('created_at', now()->month)
                                        ->whereYear('created_at', now()->year)
                                        ->count();

        // Monthly profit (assuming profit = sales for now)
        $monthlyProfit = $monthlySales;

        return view('admin.analytics', compact('monthlySales', 'monthlyServices', 'monthlyProfit'));
    }

    public function products()
    {
        if (!Session::get('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $products = Product::all();
        return view('admin.products', compact('products'));
    }

    public function addProduct(Request $request)
    {
        if (!Session::get('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'image' => $imagePath ? asset('storage/' . $imagePath) : null
        ]);

        return redirect()->route('admin.products')->with('success', 'Product added successfully.');
    }

    public function editProduct(Request $request, $id)
    {
        if (!Session::get('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $product = Product::findOrFail($id);

        if ($request->isMethod('put')) {
            $request->validate([
                'name' => 'required|string',
                'price' => 'required|numeric|min:0',
                'category_id' => 'required|exists:categories,id',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            $data = $request->only(['name', 'price', 'category_id']);

            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($product->image && str_contains($product->image, 'storage/products/')) {
                    $oldPath = str_replace(asset('storage/'), '', $product->image);
                    Storage::disk('public')->delete($oldPath);
                }
                $imagePath = $request->file('image')->store('products', 'public');
                $data['image'] = asset('storage/' . $imagePath);
            }

            $product->update($data);

            return redirect()->route('admin.products')->with('success', 'Product updated successfully.');
        }

        return view('admin.edit-product', compact('product'));
    }

    public function deleteProduct($id)
    {
        if (!Session::get('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Product deleted successfully.');
    }

    public function logout()
    {
        Session::forget('admin_logged_in');
        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }

    // Category CRUD Methods
    public function categories()
    {
        if (!Session::get('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $categories = Category::all();
        return view('admin.categories', compact('categories'));
    }

    public function addCategory(Request $request)
    {
        if (!Session::get('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'name' => 'required|string|unique:categories,name',
            'description' => 'nullable|string'
        ]);

        Category::create($request->only(['name', 'description']));

        return redirect()->route('admin.categories')->with('success', 'Category added successfully.');
    }

    public function editCategory(Request $request, $id)
    {
        if (!Session::get('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $category = Category::findOrFail($id);

        if ($request->isMethod('put')) {
            $request->validate([
                'name' => 'required|string|unique:categories,name,' . $id,
                'description' => 'nullable|string'
            ]);

            $category->update($request->only(['name', 'description']));

            return redirect()->route('admin.categories')->with('success', 'Category updated successfully.');
        }

        return view('admin.edit-category', compact('category'));
    }

    public function deleteCategory($id)
    {
        if (!Session::get('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $category = Category::findOrFail($id);

        // Check if category has products
        if ($category->products()->count() > 0) {
            return redirect()->route('admin.categories')->with('error', 'Cannot delete category with existing products.');
        }

        $category->delete();

        return redirect()->route('admin.categories')->with('success', 'Category deleted successfully.');
    }
}
