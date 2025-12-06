<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $products = Product::where('is_active', true)
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(12); // <--- GANTI get() MENJADI paginate(12)

        $categories = Category::all();

        return view('shop.index', compact('products', 'categories', 'search'));
    }

    public function category($slug): View
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        // Ganti get() menjadi paginate(12)
        $products = $category->products()
            ->where('is_active', true)
            ->latest()
            ->paginate(12);

        return view('shop.category', compact('category', 'products'));
    }

    public function show($slug): View
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Ambil 4 produk lain yang kategorinya sama, tapi bukan produk yang sedang dilihat
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'relatedProducts'));
    }
}
