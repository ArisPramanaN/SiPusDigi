<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    // Rak Buku Saya — aktif & riwayat
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'aktif');

        $aktif = Peminjaman::with('book')
            ->where('user_id', Auth::id())
            ->where('status', 'dipinjam')
            ->latest()
            ->get()
            ->map(function ($p) {
                if ($p->isTerlambat()) {
                    $p->status = 'terlambat';
                    $p->save();
                }
                return $p;
            });

        $riwayat = Peminjaman::with('book')
            ->where('user_id', Auth::id())
            ->where('status', 'dikembalikan')
            ->latest()
            ->paginate(8);

        return view('rak-buku.index', compact('aktif', 'riwayat', 'tab'));
    }

    // Tampilkan halaman konfirmasi peminjaman
    public function confirm(Book $book)
    {
        if (!$book->isAvailable()) {
            return redirect()->route('books.index')
                ->with('error', 'Stok buku sedang habis dipinjam.');
        }

        $sudahDipinjam = Peminjaman::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($sudahDipinjam) {
            return redirect()->route('rak-buku.index')
                ->with('error', 'Anda sudah meminjam buku ini.');
        }

        $tanggalPinjam  = Carbon::today();
        $tanggalKembali = $tanggalPinjam->copy()->addDays(14);

        return view('peminjaman.confirm', compact('book', 'tanggalPinjam', 'tanggalKembali'));
    }

    // Proses simpan peminjaman
    public function store(Request $request)
    {
        $request->validate([
            'book_id'             => 'required|exists:books,id',
            'durasi'              => 'required|integer|in:7,14,30',
            'tanggal_pengambilan' => 'required|date|after_or_equal:today',
            'syarat'              => 'required|accepted',
        ], [
            'durasi.required'              => 'Durasi peminjaman wajib dipilih.',
            'durasi.in'                    => 'Durasi peminjaman tidak valid.',
            'tanggal_pengambilan.required' => 'Tanggal pengambilan wajib diisi.',
            'tanggal_pengambilan.after_or_equal' => 'Tanggal pengambilan tidak boleh sebelum hari ini.',
            'syarat.required'              => 'Kamu harus menyetujui syarat dan ketentuan.',
            'syarat.accepted'              => 'Kamu harus menyetujui syarat dan ketentuan.',
        ]);

        $book = Book::findOrFail($request->book_id);

        if (!$book->isAvailable()) {
            return redirect()->route('books.index')
                ->with('error', 'Stok buku sedang habis dipinjam.');
        }

        $sudahDipinjam = Peminjaman::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($sudahDipinjam) {
            return redirect()->route('rak-buku.index')
                ->with('error', 'Anda sudah meminjam buku ini.');
        }

        $tanggalPinjam  = Carbon::parse($request->tanggal_pengambilan);
        $tanggalKembali = $tanggalPinjam->copy()->addDays((int) $request->durasi);

        $peminjaman = Peminjaman::create([
            'user_id'        => Auth::id(),
            'book_id'        => $book->id,
            'tanggal_pinjam' => $tanggalPinjam,
            'tanggal_kembali'=> $tanggalKembali,
            'status'         => 'dipinjam',
        ]);

        return redirect()->route('peminjaman.success', $peminjaman);
    }

    // Halaman sukses peminjaman
    public function success(Peminjaman $peminjaman)
    {
        abort_if($peminjaman->user_id !== Auth::id(), 403);
        $peminjaman->load('book');
        return view('peminjaman.success', compact('peminjaman'));
    }

    // Halaman konfirmasi pengembalian
    public function returnConfirm(Peminjaman $peminjaman)
    {
        abort_if($peminjaman->user_id !== Auth::id(), 403);
        abort_if($peminjaman->status === 'dikembalikan', 404);
        $peminjaman->load('book');
        return view('pengembalian.confirm', compact('peminjaman'));
    }

    // Proses pengembalian
    public function returnStore(Request $request, Peminjaman $peminjaman)
    {
        abort_if($peminjaman->user_id !== Auth::id(), 403);
        abort_if($peminjaman->status === 'dikembalikan', 404);

        $request->validate([
            'kondisi_buku' => 'required|in:baik,rusak,hilang',
            'catatan'      => 'nullable|string|max:500',
        ], [
            'kondisi_buku.required' => 'Kondisi buku wajib dipilih.',
            'kondisi_buku.in'       => 'Kondisi buku tidak valid.',
            'catatan.max'           => 'Catatan tambahan tidak boleh melebihi 500 karakter.',
        ]);

        $denda = $peminjaman->hitungDenda();

        $peminjaman->update([
            'tanggal_dikembalikan' => Carbon::today(),
            'status'               => 'dikembalikan',
            'kondisi_buku'         => $request->kondisi_buku,
            'catatan'              => $request->catatan,
            'denda'                => $denda,
        ]);

        return redirect()->route('pengembalian.success', $peminjaman);
    }

    // Halaman sukses pengembalian
    public function returnSuccess(Peminjaman $peminjaman)
    {
        abort_if($peminjaman->user_id !== Auth::id(), 403);
        $peminjaman->load('book');
        return view('pengembalian.success', compact('peminjaman'));
    }
}
