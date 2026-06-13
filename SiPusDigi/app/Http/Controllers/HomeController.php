<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Peminjaman;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $popularBooks = Book::query()
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->orderByDesc('reviews_count')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $stats = [
            'books'   => Book::count(),
            'members' => User::where('role', 'member')->count(),
            'loans'   => Peminjaman::where('status', 'dipinjam')->count(),
            'rating'  => round(Review::avg('rating') ?? 0, 1),
        ];

        return view('welcome', compact('popularBooks', 'stats'));
    }
}
