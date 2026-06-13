<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Peminjaman;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMembers     = User::where('role', 'member')->count();
        $activeMembers    = User::where('role', 'member')->where('status', 'active')->count();
        $premiumMembers   = User::where('role', 'member')->where('membership_type', 'Premium')->count();
        $suspendedMembers = User::where('role', 'member')->where('status', 'suspended')->count();

        $totalBooks       = Book::count();
        $peminjamanAktif  = Peminjaman::where('status', 'dipinjam')->count();
        $terlambat        = Peminjaman::where('status', 'terlambat')->count();

        $recentMembers = User::where('role', 'member')->latest()->take(5)->get();

        $bukuPopuler = Book::withCount('peminjaman')
            ->orderByDesc('peminjaman_count')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalMembers',
            'activeMembers',
            'premiumMembers',
            'suspendedMembers',
            'recentMembers',
            'totalBooks',
            'peminjamanAktif',
            'terlambat',
            'bukuPopuler',
        ));
    }
}