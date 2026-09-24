<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Borrowing;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = Item::count();
        $totalCategories = Category::count();
        $totalStock = Item::sum('stock');

        $borrowed = Borrowing::where('status', 'dipinjam')->count();

        $late = Borrowing::where('status', 'terlambat')->count();

        $lowStock = Item::with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->get();

        $recentBorrowings = Borrowing::with('item')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalItems',
            'totalCategories',
            'totalStock',
            'borrowed',
            'late',
            'lowStock',
            'recentBorrowings'
        ));
    }
}
