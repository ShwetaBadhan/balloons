<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Post;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        // 1. Fetch active categories with their active products
        $categories = Category::where('status', 'active')
            ->with(['products' => function ($query) {
                $query->where('status', 'active')
                      ->orderBy('is_featured', 'asc')
                      ->orderBy('created_at', 'asc');
            }])
            ->get();

        // 2. Fetch the 3 latest published blog posts
        $latestPosts = Post::where('status', 'active')
                           ->latest()
                           ->limit(3)
                           ->get();

        // 3. Count total active products
        $totalProducts = Product::where('status', 'active')->count();

        // 4. Pass ALL variables to the view
        return view('frontend.pages.index', compact('categories', 'totalProducts', 'latestPosts'));
    }

    public function blogs()
    {
       
        $categories = Category::where('status', 'active')->get();
        
        
        $allPosts = Post::where('status', 'active')->latest()->get(); 
        
       
        return view('frontend.pages.blogs', compact('categories', 'allPosts')); 
    }
    public function show(Post $post)
    {
        abort_if($post->status !== 'active', 404);

        $recentPosts = Post::where('status', 'active')
                           ->where('id', '!=', $post->id)
                           ->latest()
                           ->get();

        
        $categories = Category::where('status', 'active')->get();

       
        return view('frontend.pages.blog-details', compact('post', 'recentPosts', 'categories'));
    }
}