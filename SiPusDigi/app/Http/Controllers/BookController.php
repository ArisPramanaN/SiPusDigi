<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{

    public function index(Request $request)
    {
        $query = Book::query()->withCount('reviews');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%'.$request->search.'%')
                  ->orWhere('pengarang', 'like', '%'.$request->search.'%')
                  ->orWhere('isbn', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->stok === 'low') {
            $query->where('stok', '<=', 5);
        } elseif ($request->stok === 'available') {
            $query->where('stok', '>', 5);
        }

        match ($request->sort) {
            'title-desc' => $query->orderBy('judul', 'desc'),
            'stock-desc' => $query->orderBy('stok', 'desc'),
            'stock-asc'  => $query->orderBy('stok', 'asc'),
            'recent'     => $query->orderBy('created_at', 'desc'),
            default      => $query->orderBy('judul', 'asc'),
        };

        $books = $query->paginate(10)->withQueryString();

        $kategoris = Book::whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('buku.index', compact('books', 'kategoris'));
    }

    public function show(Book $book)
    {
        $book->loadCount('reviews');
        $book->load(['reviews' => fn ($q) => $q->with('user')->latest()->limit(5)]);

        $userPeminjaman = Auth::check()
            ? Peminjaman::where('user_id', Auth::id())
                        ->where('book_id', $book->id)
                        ->where('status', 'dipinjam')
                        ->first()
            : null;

        $userReview = Auth::check()
            ? $book->reviews->firstWhere('user_id', Auth::id())
            : null;

        return view('books.show', compact('book', 'userPeminjaman', 'userReview'));
    }
}
