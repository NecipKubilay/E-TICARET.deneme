<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Ana sayfa - Ürün listesi
     */
    public function index(): View
    {
        $products = Product::orderBy('created_at', 'desc')->paginate(12);

        return view('home', compact('products'));
    }
}
