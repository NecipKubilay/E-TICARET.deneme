<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Ürün listesi
     */
    public function index(): View
    {
        $products = Product::orderBy('created_at', 'desc')->paginate(12);

        return view('products.index', compact('products'));
    }

    /**
     * Ürün detay sayfası
     */
    public function show(Product $product): View
    {
        return view('products.show', compact('product'));
    }
}
