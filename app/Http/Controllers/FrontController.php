<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;

class FrontController extends Controller
{
    public function home()
    {
        $latestArticles = Article::where('is_published', true)->latest()->take(3)->get();
        $products = Product::where('is_active', true)->latest()->take(6)->get();
        $galleries = Gallery::latest()->take(6)->get();
        return view('front.home', compact('latestArticles', 'products', 'galleries'));
    }

    public function about()
    {
        $profiles = CompanyProfile::orderBy('order')->get();
        return view('front.about', compact('profiles'));
    }

    public function products()
    {
        $products = Product::where('is_active', true)->latest()->paginate(9);
        return view('front.products', compact('products'));
    }

    public function news()
    {
        $articles = Article::where('is_published', true)->latest()->paginate(9);
        return view('front.news', compact('articles'));
    }

    public function newsDetail(string $slug)
    {
        $article = Article::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $related = Article::where('is_published', true)
            ->where('id', '!=', $article->id)
            ->latest()->take(3)->get();
        return view('front.news-detail', compact('article', 'related'));
    }

    public function gallery()
    {
        $galleries = Gallery::latest()->paginate(12);
        return view('front.gallery', compact('galleries'));
    }
}
