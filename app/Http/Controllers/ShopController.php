<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', 'active')
            ->with(['products' => function ($query) {
                $query->where('status', 'active')
                      ->orderBy('is_featured', 'desc')
                      ->orderBy('created_at', 'desc');
            }])
            ->get();

        $totalProducts = Product::where('status', 'active')->count();

        return view('frontend.pages.index', compact('categories', 'totalProducts'));
    }
}