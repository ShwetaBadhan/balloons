<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the homepage.
     */
    public function index()
    {
        // Fetch only the 3 latest published posts
        $latestPosts = Post::where('status', 'published')
                           ->latest()
                           ->limit(3)
                           ->get();

        // Pass the data to your view 
        // Note: Change 'welcome' to your actual homepage view name (e.g., 'home', 'frontend.index')
        return view('frontend.pages.index', compact('latestPosts'));
    }
}