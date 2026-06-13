@extends('layouts.admin')
@section('title', 'Berhasil')

@section('content')
<div class="content-area">
<div style="display:flex; align-items:center; justify-content:center; min-height:60vh;">
    <div style="text-align:center; max-width:560px; width:100%;">

        {{-- Icon centang --}}
        <div style="width:80px; height:80px; background:#FF5722; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 24px;">
            <i class="ti ti-check" style="font-size:36px; color:#fff;"></i>
        </div>

        <h1 style="font-size:2rem; font-weight:800; color:var(--text); margin-bottom:8px;">Berhasil!</h1>
        <p style="color:var(--text-muted); font-size:0.95rem; margin-bottom:28px;">
            Operasi pengelolaan data anggota telah berhasil diproses ke dalam database perpustakaan.
        </p>

        {{-- Card info member --}}
        @if(isset($member))
        <div style="background:#fff; border:1px solid #E5E7EB; border-radius:16px; overflow:hidden; text-align:left; margin-bottom:28px; box-shadow: 0 2px 12px rgba(0,0,0,0.06);">

            {{-- Bagian atas --}}
            <div style="background:#fff; padding:12px;">
                <div style="background:#EEF2FF; border-radius:12px; padding:16px 20px; display:flex; align-items:center; justify-content:space-between;">
                    <div style="display:flex; align-items:center; gap:14px;">
                        <div style="width:48px; height:48px; border-radius:50%; background:#FF5722; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <span style="color:#fff; font-weight:700; font-size:16px; letter-spacing:0.5px;">
                                {{ strtoupper(substr($member->name, 0, 2)) }}
                            </span>
                        </div>
                        <div>
                            <div style="font-weight:700; color:#0D1B2A; font-size:15px;">{{ $member->name }}</div>
                            <div style="font-size:12px; color:#9CA3AF; margin-top:2px;">{{ $member->member_id ?? '-' }}</div>
                        </div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-size:10px; color:#9CA3AF; font-weight:600; letter-spacing:0.5px; margin-bottom:6px;">STATUS AKSI</div>
                        <span style="background:#FEF3F2; color:#D44A2A; font-size:12px; font-weight:600; padding:5px 12px; border-radius:20px; display:inline-flex; align-items:center; gap:5px;">
                            <i class="ti ti-refresh" style="font-size:11px;"></i>
                            {{ $action ?? 'Data Diperbarui' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Bagian bawah: putih --}}
            <div style="background:#fff; padding:16px 24px; display:flex; flex-direction:column; gap:12px;">
                <div style="display:flex; justify-content:space-between; align-items:center; font-size:13px;">
                    <span style="color:#9CA3AF; font-weight:500;">Waktu Eksekusi</span>
                    <span style="color:#0D1B2A; font-weight:600;">{{ now()->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center; font-size:13px;">
                    <span style="color:#9CA3AF; font-weight:500;">Admin Pelaksana</span>
                    <span style="color:#0D1B2A; font-weight:600;">{{ auth()->user()->name }}</span>
                </div>
            </div>

        </div>
        @endif

        {{-- Tombol aksi --}}
        <div style="display:flex; gap:12px; justify-content:center;">
            <a href="{{ route('admin.members.index') }}" class="btn-navy">
                <i class="ti ti-users"></i> Kembali ke Daftar
            </a>
            @if(isset($member))
            <a href="{{ route('admin.members.edit', $member) }}" class="btn-outline-brand">
                <i class="ti ti-user-edit"></i> Kelola Anggota
            </a>
            @endif
        </div>

    </div>
</div>
</div>
@endsection