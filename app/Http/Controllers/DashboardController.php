<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get statistics
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalCategories = Category::count();

        // Get recent invoices/orders (assuming you have an Order model)
        // If not, we'll use recent products as placeholder
        $recentInvoices = Product::latest()->take(6)->get();

        // Get recent transactions (you can customize this based on your actual transaction model)
        $recentTransactions = Product::latest()->take(5)->get();

        // Sales data for charts (last 6 months)
        $salesData = $this->getSalesData();

        return view('backend.pages.dashboard', compact(
            'totalUsers',
            'totalProducts',
            'totalCategories',
            'recentInvoices',
            'recentTransactions',
            'salesData'
        ));
    }

    private function getSalesData()
    {
        // Example: Get monthly sales data
        // Customize this based on your actual Order/Sales model
        return [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            'income' => [58400, 62000, 55000, 71000, 68000, 75000],
            'expenses' => [32400, 35000, 30000, 38000, 36000, 40000],
        ];
    }
}
