<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Halaman utama rating — pilih buku & lihat ulasan user
    public function index()
    {
        $books  = Book::withCount('reviews')->with(['reviews' => function ($q) {
            $q->where('user_id', Auth::id());
        }])->latest()->get();

        // Review milik user yang sedang login
        $myReviews = Review::with('book')
                           ->where('user_id', Auth::id())
                           ->latest()
                           ->get();

        return view('reviews.index', compact('books', 'myReviews'));
    }

    // Form tulis ulasan untuk buku tertentu
    public function create(Book $book)
    {
        // Cek apakah sudah pernah review buku ini
        $existing = Review::where('user_id', Auth::id())
                          ->where('book_id', $book->id)
                          ->first();

        if ($existing) {
            return redirect()->route('reviews.edit', $existing)
                             ->with('info', 'Anda sudah pernah mengulas buku ini. Silakan edit ulasan Anda.');
        }

        return view('reviews.create', compact('book'));
    }

    // Simpan ulasan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id'   => 'required|exists:books,id',
            'rating'    => 'required|integer|min:1|max:5',
            'ulasan'    => 'nullable|string|max:1000',
            'is_anonim' => 'boolean',
        ]);

        // Cegah duplikat
        $existing = Review::where('user_id', Auth::id())
                          ->where('book_id', $validated['book_id'])
                          ->first();

        if ($existing) {
            return redirect()->route('reviews.edit', $existing)
                             ->with('info', 'Anda sudah mengulas buku ini. Silakan edit.');
        }

        $review = Review::create([
            'user_id'   => Auth::id(),
            'book_id'   => $validated['book_id'],
            'rating'    => $validated['rating'],
            'ulasan'    => $validated['ulasan'] ?? null,
            'is_anonim' => $request->boolean('is_anonim'),
        ]);

        return redirect()->route('reviews.thanks', $review);
    }

    // Form edit ulasan
    public function edit(Review $review)
    {
        // Pastikan hanya pemilik yang bisa edit
        abort_if($review->user_id !== Auth::id(), 403);

        $book = $review->book;
        return view('reviews.edit', compact('review', 'book'));
    }

    // Update ulasan
    public function update(Request $request, Review $review)
    {
        abort_if($review->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'rating'    => 'required|integer|min:1|max:5',
            'ulasan'    => 'nullable|string|max:1000',
            'is_anonim' => 'boolean',
        ]);

        $review->update([
            'rating'    => $validated['rating'],
            'ulasan'    => $validated['ulasan'] ?? null,
            'is_anonim' => $request->boolean('is_anonim'),
        ]);

        return redirect()->route('reviews.index')
                         ->with('success', 'Ulasan berhasil diperbarui!');
    }

    // Hapus ulasan
    public function destroy(Review $review)
    {
        abort_if($review->user_id !== Auth::id(), 403);

        $review->delete();

        return redirect()->route('reviews.index')
                         ->with('success', 'Ulasan berhasil dihapus.');
    }

    // Halaman terima kasih setelah submit ulasan
    public function thanks(Review $review)
    {
        abort_if($review->user_id !== Auth::id(), 403);
        $review->load('book');
        return view('reviews.thanks', compact('review'));
    }
}