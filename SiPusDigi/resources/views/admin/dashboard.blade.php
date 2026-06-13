@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="content-area">

    {{-- Page Header --}}
    <div class="page-header">
        <div class="page-header-text">
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Selamat datang kembali, {{ auth()->user()->name }}!</p>
        </div>
        <a href="{{ route('admin.members.create') }}" class="btn-add">
            <span class="btn-add-icon">+</span>
            <span>Tambah Anggota<br>Baru</span>
        </a>
    </div>

    {{-- Stat Cards --}}
    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:24px;">

        <div style="background:var(--white); border:1px solid var(--neutral-lighter); border-radius:var(--radius-lg); padding:20px;">
            <div style="width:40px; height:40px; border-radius:10px; background:#E6F1FB; display:flex; align-items:center; justify-content:center; margin-bottom:12px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#185FA5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
            <div style="font-size:11px; font-weight:700; letter-spacing:0.5px; color:var(--neutral-light); text-transform:uppercase; margin-bottom:6px;">Total Buku</div>
            <div style="font-family:var(--font-headline); font-size:28px; font-weight:800; color:var(--primary); line-height:1;">{{ $totalBooks }}</div>
            <div style="font-size:12px; color:var(--neutral-light); margin-top:5px;">koleksi tersedia</div>
        </div>

        <div style="background:var(--white); border:1px solid var(--neutral-lighter); border-radius:var(--radius-lg); padding:20px;">
            <div style="width:40px; height:40px; border-radius:10px; background:#FAECE7; display:flex; align-items:center; justify-content:center; margin-bottom:12px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#AE3115" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div style="font-size:11px; font-weight:700; letter-spacing:0.5px; color:var(--neutral-light); text-transform:uppercase; margin-bottom:6px;">Total Anggota</div>
            <div style="font-family:var(--font-headline); font-size:28px; font-weight:800; color:var(--primary); line-height:1;">{{ $totalMembers }}</div>
            <div style="font-size:12px; color:var(--success); margin-top:5px;">+12% minggu ini</div>
        </div>

        <div style="background:var(--white); border:1px solid var(--neutral-lighter); border-radius:var(--radius-lg); padding:20px;">
            <div style="width:40px; height:40px; border-radius:10px; background:#EAF3DE; display:flex; align-items:center; justify-content:center; margin-bottom:12px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#3B6D11" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 3H1v18h15"/><path d="M16 3l5 5-5 5"/><line x1="8" y1="12" x2="21" y2="12"/></svg>
            </div>
            <div style="font-size:11px; font-weight:700; letter-spacing:0.5px; color:var(--neutral-light); text-transform:uppercase; margin-bottom:6px;">Peminjaman Aktif</div>
            <div style="font-family:var(--font-headline); font-size:28px; font-weight:800; color:var(--primary); line-height:1;">{{ $peminjamanAktif }}</div>
            <div style="font-size:12px; color:var(--neutral-light); margin-top:5px;">sedang dipinjam</div>
        </div>

        <div style="background:var(--white); border:1px solid var(--neutral-lighter); border-radius:var(--radius-lg); padding:20px;">
            <div style="width:40px; height:40px; border-radius:10px; background:#FCEBEB; display:flex; align-items:center; justify-content:center; margin-bottom:12px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#A32D2D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            </div>
            <div style="font-size:11px; font-weight:700; letter-spacing:0.5px; color:var(--neutral-light); text-transform:uppercase; margin-bottom:6px;">Terlambat</div>
            <div style="font-family:var(--font-headline); font-size:28px; font-weight:800; color:var(--primary); line-height:1;">{{ $terlambat }}</div>
            <div style="font-size:12px; color:var(--neutral-light); margin-top:5px;">overdue</div>
        </div>

    </div>

    {{-- Main Grid --}}
    <div style="display:grid; grid-template-columns:1fr 260px; gap:16px;">

        {{-- Kolom Kiri --}}
        <div style="display:flex; flex-direction:column; gap:16px;">

            {{-- Anggota Terbaru --}}
            <div style="background:var(--white); border:1px solid var(--neutral-lighter); border-radius:var(--radius-lg); overflow:hidden; box-shadow:var(--shadow-sm);">
                <div style="display:flex; align-items:center; justify-content:space-between; padding:16px 20px; border-bottom:1px solid var(--neutral-lighter);">
                    <div style="display:flex; align-items:center; gap:8px; font-family:var(--font-headline); font-size:15px; font-weight:800; color:var(--primary);">
                        <div style="width:10px; height:10px; background:var(--secondary); border-radius:2px;"></div>
                        Anggota Terbaru
                    </div>
                    <a href="{{ route('admin.members.index') }}"
                       style="display:inline-flex; align-items:center; gap:4px; font-size:12px; font-weight:600; color:var(--secondary); text-decoration:none;">
                        Lihat Semua →
                    </a>
                </div>
                <div style="padding:0 20px;">
                    @forelse($recentMembers as $member)
                    <div style="display:flex; align-items:center; gap:10px; padding:12px 0; border-bottom:1px solid var(--neutral-lighter);">
                        <div style="width:34px; height:34px; border-radius:50%; background:#FAECE7; color:#993C1D; font-size:11px; font-weight:700; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-family:var(--font-headline);">
                            {{ strtoupper(substr($member->name, 0, 2)) }}
                        </div>
                        <div style="flex:1; min-width:0;">
                            <div style="font-size:13px; font-weight:600; color:var(--primary);">{{ $member->name }}</div>
                            <div style="font-size:11px; color:var(--neutral-light);">{{ $member->member_id ?? '-' }}</div>
                        </div>
                        <span style="display:inline-block; padding:3px 10px; border-radius:100px; font-size:11px; font-weight:600; background:#EAF3DE; color:#3B6D11;">
                            {{ ucfirst($member->status ?? 'Active') }}
                        </span>
                    </div>
                    @empty
                    <div style="text-align:center; padding:40px 0; color:var(--neutral-light); font-size:13px;">
                        Belum ada anggota.
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Buku Terpopuler --}}
            <div style="background:var(--white); border:1px solid var(--neutral-lighter); border-radius:var(--radius-lg); overflow:hidden; box-shadow:var(--shadow-sm);">
                <div style="display:flex; align-items:center; justify-content:space-between; padding:16px 20px; border-bottom:1px solid var(--neutral-lighter);">
                    <div style="display:flex; align-items:center; gap:8px; font-family:var(--font-headline); font-size:15px; font-weight:800; color:var(--primary);">
                        <div style="width:10px; height:10px; background:var(--secondary); border-radius:2px;"></div>
                        Buku Terpopuler
                    </div>
                    <a href="{{ route('admin.books.index') }}"
                       style="display:inline-flex; align-items:center; gap:4px; font-size:12px; font-weight:600; color:var(--secondary); text-decoration:none;">
                        Lihat Semua →
                    </a>
                </div>
                <table style="width:100%; border-collapse:collapse;">
                    <thead>
                        <tr style="border-bottom:1px solid var(--neutral-lighter);">
                            <th style="padding:10px 20px; font-size:10.5px; font-weight:700; color:var(--neutral-light); text-transform:uppercase; letter-spacing:0.5px; background:var(--neutral-lightest); text-align:left;">#</th>
                            <th style="padding:10px 20px; font-size:10.5px; font-weight:700; color:var(--neutral-light); text-transform:uppercase; letter-spacing:0.5px; background:var(--neutral-lightest); text-align:left;">Judul</th>
                            <th style="padding:10px 20px; font-size:10.5px; font-weight:700; color:var(--neutral-light); text-transform:uppercase; letter-spacing:0.5px; background:var(--neutral-lightest); text-align:left;">Kategori</th>
                            <th style="padding:10px 20px; font-size:10.5px; font-weight:700; color:var(--neutral-light); text-transform:uppercase; letter-spacing:0.5px; background:var(--neutral-lightest); text-align:left;">Dipinjam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bukuPopuler as $buku)
                        <tr style="border-bottom:1px solid var(--neutral-lighter);">
                            <td style="padding:12px 20px; font-size:13px; font-weight:700; color:var(--neutral-light);">{{ $loop->iteration }}</td>
                            <td style="padding:12px 20px; font-size:13px; font-weight:600; color:var(--primary);">{{ $buku->judul }}</td>
                            <td style="padding:12px 20px;">
                                <span class="cat-badge">{{ $buku->kategori ?? '-' }}</span>
                            </td>
                            <td style="padding:12px 20px; font-size:13px; font-weight:600; color:var(--primary);">{{ $buku->peminjaman_count }}x</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align:center; padding:40px; color:var(--neutral-light); font-size:13px;">
                                Belum ada data buku.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        {{-- Kolom Kanan --}}
        <div style="display:flex; flex-direction:column; gap:16px;">

            {{-- Aksi Cepat --}}
            <div style="background:var(--white); border:1px solid var(--neutral-lighter); border-radius:var(--radius-lg); overflow:hidden; box-shadow:var(--shadow-sm);">
                <div style="padding:16px 20px; border-bottom:1px solid var(--neutral-lighter);">
                    <div style="display:flex; align-items:center; gap:8px; font-family:var(--font-headline); font-size:15px; font-weight:800; color:var(--primary);">
                        <div style="width:10px; height:10px; background:var(--secondary); border-radius:2px;"></div>
                        Aksi Cepat
                    </div>
                </div>
                <div style="padding:14px 16px; display:flex; flex-direction:column; gap:8px;">
                    <a href="{{ route('admin.members.create') }}"
                       style="display:flex; align-items:center; gap:10px; padding:10px 12px; border:1.5px solid var(--neutral-lighter); border-radius:var(--radius-md); font-size:13px; font-weight:500; color:var(--primary); text-decoration:none; transition:all 0.2s;"
                       onmouseover="this.style.borderColor='var(--secondary)';this.style.color='var(--secondary)'"
                       onmouseout="this.style.borderColor='var(--neutral-lighter)';this.style.color='var(--primary)'">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--secondary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                        Tambah Anggota
                    </a>
                    <a href="{{ route('admin.books.create') }}"
                       style="display:flex; align-items:center; gap:10px; padding:10px 12px; border:1.5px solid var(--neutral-lighter); border-radius:var(--radius-md); font-size:13px; font-weight:500; color:var(--primary); text-decoration:none; transition:all 0.2s;"
                       onmouseover="this.style.borderColor='var(--secondary)';this.style.color='var(--secondary)'"
                       onmouseout="this.style.borderColor='var(--neutral-lighter)';this.style.color='var(--primary)'">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--secondary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><line x1="12" y1="11" x2="12" y2="17"/><line x1="9" y1="14" x2="15" y2="14"/></svg>
                        Tambah Buku
                    </a>
                    <a href="#"
                       style="display:flex; align-items:center; gap:10px; padding:10px 12px; border:1.5px solid var(--neutral-lighter); border-radius:var(--radius-md); font-size:13px; font-weight:500; color:var(--primary); text-decoration:none; transition:all 0.2s;"
                       onmouseover="this.style.borderColor='var(--secondary)';this.style.color='var(--secondary)'"
                       onmouseout="this.style.borderColor='var(--neutral-lighter)';this.style.color='var(--primary)'">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--secondary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 3H1v18h15"/><path d="M16 3l5 5-5 5"/><line x1="8" y1="12" x2="21" y2="12"/></svg>
                        Catat Peminjaman
                    </a>
                    <a href="#"
                       style="display:flex; align-items:center; gap:10px; padding:10px 12px; border:1.5px solid var(--neutral-lighter); border-radius:var(--radius-md); font-size:13px; font-weight:500; color:var(--primary); text-decoration:none; transition:all 0.2s;"
                       onmouseover="this.style.borderColor='var(--secondary)';this.style.color='var(--secondary)'"
                       onmouseout="this.style.borderColor='var(--neutral-lighter)';this.style.color='var(--primary)'">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--secondary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                        Lihat Laporan
                    </a>
                </div>
            </div>

            {{-- Peminjaman Aktif Widget --}}
            <div style="background:var(--primary); border-radius:var(--radius-lg); padding:20px; position:relative; overflow:hidden;">
                <div style="font-size:10px; font-weight:700; letter-spacing:0.8px; color:rgba(255,255,255,0.5); margin-bottom:8px; text-transform:uppercase;">Peminjaman Aktif</div>
                <div style="font-family:var(--font-headline); font-size:36px; font-weight:800; color:#fff; line-height:1; margin-bottom:6px;">{{ $peminjamanAktif }}</div>
                <div style="font-size:12px; color:rgba(255,255,255,0.45);">
                    {{ $terlambat > 0 ? $terlambat.' terlambat' : 'Semua tepat waktu' }}
                </div>
                <svg style="position:absolute; right:16px; top:16px; opacity:0.15;" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 3H1v18h15"/><path d="M16 3l5 5-5 5"/><line x1="8" y1="12" x2="21" y2="12"/></svg>
            </div>

        </div>
    </div>

</div>
@endsection