<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'articles'  => Article::count(),
            'products'  => Product::count(),
            'profiles'  => CompanyProfile::count(),
            'galleries' => Gallery::count(),
        ];

        $latestArticles = Article::latest()->take(5)->get();
        $latestProducts = Product::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestArticles', 'latestProducts'));
    }
}
