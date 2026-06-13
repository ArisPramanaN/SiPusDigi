<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Peminjaman;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $peminjamanAktif = Peminjaman::with('book')
            ->where('user_id', $user->id)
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

        $totalPinjam   = Peminjaman::where('user_id', $user->id)->count();
        $totalKembali  = Peminjaman::where('user_id', $user->id)->where('status', 'dikembalikan')->count();
        $totalUlasan   = Review::where('user_id', $user->id)->count();
        $terlambat     = $peminjamanAktif->where('status', 'terlambat')->count();

        $bukuPopuler = Book::withCount('peminjaman')
            ->orderByDesc('peminjaman_count')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'peminjamanAktif',
            'totalPinjam',
            'totalKembali',
            'totalUlasan',
            'terlambat',
            'bukuPopuler',
        ));
    }
}
