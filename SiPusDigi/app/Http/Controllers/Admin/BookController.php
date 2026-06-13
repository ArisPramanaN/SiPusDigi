<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->get();

        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'        => ['required', 'string', 'max:255'],
            'pengarang'    => ['required', 'string', 'max:255'],
            'penerbit'     => ['nullable', 'string', 'max:255'],
            'isbn'         => ['nullable', 'string', 'max:20', 'unique:books,isbn'],
            'tahun_terbit' => ['nullable', 'digits:4', 'integer', 'min:1000', 'max:' . date('Y')],
            'kategori'     => ['nullable', 'string', 'max:100'],
            'stok'         => ['required', 'integer', 'min:0', 'max:9999'],
            'deskripsi'    => ['nullable', 'string'],
            'cover'        => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ], [
            'judul.required'     => 'Judul buku wajib diisi.',
            'pengarang.required' => 'Nama penulis wajib diisi.',
            'isbn.unique'        => 'ISBN sudah terdaftar.',
            'tahun_terbit.digits' => 'Tahun terbit harus 4 digit.',
            'stok.required'      => 'Jumlah stok wajib diisi.',
            'cover.image'        => 'Cover harus berupa gambar.',
            'cover.max'          => 'Ukuran cover maksimum 5MB.',
        ]);

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book = Book::create($validated);

        return redirect()->route('admin.books.success', $book)
            ->with('action', 'Buku Ditambahkan');
    }

    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'judul'        => ['required', 'string', 'max:255'],
            'pengarang'    => ['required', 'string', 'max:255'],
            'penerbit'     => ['nullable', 'string', 'max:255'],
            'isbn'         => ['nullable', 'string', 'max:20', 'unique:books,isbn,' . $book->id],
            'tahun_terbit' => ['nullable', 'digits:4', 'integer', 'min:1000', 'max:' . date('Y')],
            'kategori'     => ['nullable', 'string', 'max:100'],
            'stok'         => ['required', 'integer', 'min:0', 'max:9999'],
            'deskripsi'    => ['nullable', 'string'],
            'cover'        => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ], [
            'judul.required'     => 'Judul buku wajib diisi.',
            'pengarang.required' => 'Nama penulis wajib diisi.',
            'isbn.unique'        => 'ISBN sudah digunakan buku lain.',
            'tahun_terbit.digits' => 'Tahun terbit harus 4 digit.',
            'stok.required'      => 'Jumlah stok wajib diisi.',
            'cover.image'        => 'Cover harus berupa gambar.',
            'cover.max'          => 'Ukuran cover maksimum 5MB.',
        ]);

        if ($request->hasFile('cover')) {
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($validated);

        return redirect()->route('admin.books.success', $book)
            ->with('action', 'Data Diperbarui');
    }

    public function destroy(Book $book)
    {
        $bookData = $book->only([
            'judul', 'pengarang', 'isbn', 'kategori', 'stok', 'cover',
        ]);

        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();

        return redirect()->route('admin.books.delete-success')
            ->with('deleted_book', $bookData);
    }

    public function deleteSuccess()
    {
        $book = session('deleted_book');

        if (!$book) {
            return redirect()->route('admin.books.index');
        }

        return view('admin.books.delete-success', compact('book'));
    }

    public function success(Book $book)
    {
        $action = session('action', 'Data Diperbarui');

        return view('admin.books.success', compact('book', 'action'));
    }
}
