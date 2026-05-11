<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_books' => Book::count(),
            'total_categories' => Category::count(),
            'out_of_stock' => Book::where('stock', 0)->count(),
        ];
        
        return view('admin.dashboard', compact('stats'));
    }
}
