<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Category;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::latest()->get();
        $categories = Category::all();

        return view('home', compact('news', 'categories'));
    }

    public function category($slug)
    {
        $filtered = News::where('category', $slug)->get();
        $categories = Category::all();

        return view('category', [
            'category' => ucfirst($slug),
            'news' => $filtered,
            'categories' => $categories
        ]);
    }

    public function show($slug)
    {
        $article = News::where('slug', $slug)->firstOrFail();
        $categories = Category::all();

        return view('detail', [
            'article' => $article,
            'categories' => $categories
        ]);
    }
}
