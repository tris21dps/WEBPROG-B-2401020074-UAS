<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'total_news' => News::count(),
            'total_category' => News::distinct('category')->count()
        ]);
    }
}
