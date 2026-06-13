@extends('layouts.admin')
@section('title', 'Detail Anggota')

@section('content')
<div class="content-area">

<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span style="color:var(--neutral-lighter)">›</span>
    <a href="{{ route('admin.members.index') }}">Members</a>
    <span style="color:var(--neutral-lighter)">›</span>
    <span class="current">Detail Anggota</span>
</div>

<div class="page-header">
    <div class="page-header-text">
        <h1 class="page-title">Detail Anggota</h1>
        <p class="page-subtitle">Informasi lengkap profil dan keanggotaan {{ $member->name }}.</p>
    </div>
    <a href="{{ route('admin.members.edit', $member) }}" class="btn-add">
        <span class="btn-add-icon">✎</span>
        <span>Edit<br>Anggota</span>
    </a>
</div>

{{-- Card Profil Atas --}}
<div style="background:#0B1C30; border-radius:16px; padding:28px 32px; display:flex; align-items:center; gap:24px; margin-bottom:16px; position:relative; overflow:hidden;">
    <div style="position:absolute; right:-20px; top:-20px; width:180px; height:180px; border-radius:50%; background:rgba(255,255,255,0.04);"></div>
    <div style="position:absolute; right:60px; bottom:-40px; width:120px; height:120px; border-radius:50%; background:rgba(255,255,255,0.03);"></div>

    <div style="width:72px; height:72px; border-radius:50%; background:#F2654A; display:flex; align-items:center; justify-content:center; font-size:26px; font-weight:700; color:#fff; flex-shrink:0;">
        {{ strtoupper(substr($member->name, 0, 2)) }}
    </div>

    <div style="flex:1; min-width:0;">
        <div style="font-size:20px; font-weight:700; color:#fff; margin-bottom:4px;">{{ $member->name }}</div>
        <div style="font-size:13px; color:rgba(255,255,255,0.5); margin-bottom:10px;">{{ $member->email }}</div>
        <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
            <span style="font-size:11px; font-weight:600; padding:4px 12px; border-radius:20px; background:rgba(255,255,255,0.1); color:#fff;">
                {{ $member->membership_type ?? 'Tidak diketahui' }}
            </span>
            @php
                $statusColor = match($member->status ?? 'active') {
                    'active'    => ['bg'=>'#EAF3DE','color'=>'#3B6D11'],
                    'suspended' => ['bg'=>'#FEF3CD','color'=>'#856404'],
                    'inactive'  => ['bg'=>'#FCEBEB','color'=>'#A32D2D'],
                    default     => ['bg'=>'#F3F4F6','color'=>'#6B7280'],
                };
            @endphp
            <span style="font-size:11px; font-weight:600; padding:4px 12px; border-radius:20px; background:{{ $statusColor['bg'] }}; color:{{ $statusColor['color'] }};">
                {{ ucfirst($member->status ?? 'active') }}
            </span>
            <span style="font-size:11px; color:rgba(255,255,255,0.4);">
                ID: {{ $member->member_id ?? '-' }}
            </span>
        </div>
    </div>

</div>

{{-- Detail Info Pribadi --}}
<div class="card">
    <div class="card-header">
        <div class="card-title">
            <div class="card-title-dot"></div>
            Informasi Pribadi
        </div>
    </div>
    <div style="padding:20px 24px; display:grid; grid-template-columns:1fr 1fr; gap:20px;">

        <div>
            <div style="font-size:10px; font-weight:600; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Nama Lengkap</div>
            <div style="font-size:14px; color:var(--text); font-weight:500;">{{ $member->name }}</div>
        </div>

        <div>
            <div style="font-size:10px; font-weight:600; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Email</div>
            <div style="font-size:14px; color:var(--text);">{{ $member->email }}</div>
        </div>

        <div>
            <div style="font-size:10px; font-weight:600; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Nomor Telepon</div>
            <div style="font-size:14px; color:var(--text);">{{ $member->telepon ?? '-' }}</div>
        </div>

        <div>
            <div style="font-size:10px; font-weight:600; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Tanggal Lahir</div>
            <div style="font-size:14px; color:var(--text);">
                {{ $member->tanggal_lahir ? \Carbon\Carbon::parse($member->tanggal_lahir)->format('d F Y') : '-' }}
            </div>
        </div>

        <div>
            <div style="font-size:10px; font-weight:600; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Jenis Kelamin</div>
            <div style="font-size:14px; color:var(--text);">{{ $member->jenis_kelamin ?? '-' }}</div>
        </div>

        <div>
            <div style="font-size:10px; font-weight:600; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Tipe Keanggotaan</div>
            <div style="font-size:14px; color:var(--text);">{{ $member->membership_type ?? '-' }}</div>
        </div>

        @if($member->institusi)
        <div>
            <div style="font-size:10px; font-weight:600; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Institusi</div>
            <div style="font-size:14px; color:var(--text);">{{ $member->institusi }}</div>
        </div>
        @endif

        @if($member->jurusan)
        <div>
            <div style="font-size:10px; font-weight:600; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">
                {{ $member->membership_type == 'Mahasiswa' ? 'Program Studi' : 'Jurusan' }}
            </div>
            <div style="font-size:14px; color:var(--text);">{{ $member->jurusan }}</div>
        </div>
        @endif

        @if($member->nomor_identitas_akademik)
        <div>
            <div style="font-size:10px; font-weight:600; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">
                @if($member->membership_type == 'Mahasiswa') NIM
                @elseif($member->membership_type == 'Pelajar') NISN
                @else NIP / NIDN
                @endif
            </div>
            <div style="font-size:14px; color:var(--text);">{{ $member->nomor_identitas_akademik }}</div>
        </div>
        @endif

        @if($member->jenjang)
        <div>
            <div style="font-size:10px; font-weight:600; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Jenjang</div>
            <div style="font-size:14px; color:var(--text);">{{ $member->jenjang }}</div>
        </div>
        @endif

        @if($member->semester)
        <div>
            <div style="font-size:10px; font-weight:600; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Semester</div>
            <div style="font-size:14px; color:var(--text);">Semester {{ $member->semester }}</div>
        </div>
        @endif

        @if($member->kelas)
        <div>
            <div style="font-size:10px; font-weight:600; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Kelas</div>
            <div style="font-size:14px; color:var(--text);">Kelas {{ $member->kelas }}</div>
        </div>
        @endif

        @if($member->mata_kuliah)
        <div style="grid-column: span 2;">
            <div style="font-size:10px; font-weight:600; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Mata Kuliah Diampu</div>
            <div style="font-size:14px; color:var(--text);">{{ $member->mata_kuliah }}</div>
        </div>
        @endif

        @if($member->alamat)
        <div style="grid-column: span 2;">
            <div style="font-size:10px; font-weight:600; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Alamat</div>
            <div style="font-size:14px; color:var(--text);">
                {{ $member->alamat }}
                @if($member->kota || $member->provinsi)
                    , {{ $member->kota ?? '' }}{{ $member->kota && $member->provinsi ? ', ' : '' }}{{ $member->provinsi ?? '' }}
                @endif
                @if($member->kode_pos)
                    {{ $member->kode_pos }}
                @endif
            </div>
        </div>
        @endif

        <div>
            <div style="font-size:10px; font-weight:600; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Bergabung Sejak</div>
            <div style="font-size:14px; color:var(--text);">
                {{ $member->created_at->format('d F Y') }}
            </div>
        </div>

    </div>
</div>

</div>
@endsection