@extends('layouts.admin')
@section('title', 'Kelola Anggota')

@section('content')
<div class="content-area">

    <div class="breadcrumb">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <span style="color:var(--neutral-lighter)">›</span>
        <span class="current">Members</span>
    </div>

    <div class="page-header">
        <div class="page-header-text">
            <h1 class="page-title">Kelola Anggota</h1>
            <p class="page-subtitle">Kelola basis data anggota perpustakaan digital SIPusDiGi.</p>
        </div>
        <a href="{{ route('admin.members.create') }}" class="btn-add">
            <span class="btn-add-icon">+</span>
            <span>Tambah Anggota<br>Baru</span>
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        <i class="ti ti-circle-check"></i> {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="table-card">
        <div class="toolbar">
            <div class="toolbar-left">
                <button type="button" class="toolbar-btn">
                    <i class="ti ti-filter"></i> Semua Status
                </button>
                <button type="button" class="toolbar-btn">
                    Tipe Keanggotaan
                </button>
                <form method="GET" action="{{ route('admin.members.index') }}" style="display:flex;">
                    <div style="display:flex; align-items:center; gap:6px; border:1.5px solid var(--neutral-lighter); border-radius:var(--radius-sm); padding:7px 12px; background:#fff;">
                        <i class="ti ti-search" style="font-size:13px; color:var(--neutral-light);"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari nama atau email..."
                               style="border:none; outline:none; font-size:13px; background:none; width:180px; font-family:var(--font-body); color:var(--primary);">
                    </div>
                </form>
            </div>
            <div class="toolbar-info">Menampilkan <strong>{{ $members->total() }}</strong> Anggota</div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nama & Avatar</th>
                        <th>ID Anggota</th>
                        <th>Tipe</th>
                        <th>Status</th>
                        <th>Tanggal Bergabung</th>
                        <th class="right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                    @php
                        $colors = [
                            ['bg'=>'#FAECE7','color'=>'#993C1D'],
                            ['bg'=>'#E6F1FB','color'=>'#185FA5'],
                            ['bg'=>'#EAF3DE','color'=>'#3B6D11'],
                            ['bg'=>'#EEEDFE','color'=>'#3C3489'],
                            ['bg'=>'#E1F5EE','color'=>'#0F6E56'],
                        ];
                        $c = $colors[$member->id % count($colors)];
                    @endphp
                    <tr>
                        <td>
                            <div class="member-cell">
                                <div class="avatar-circle" style="background:{{ $c['bg'] }}; color:{{ $c['color'] }};">
                                    {{ strtoupper(substr($member->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="member-name">{{ $member->name }}</div>
                                    <div class="member-email">{{ $member->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="member-id">{{ $member->member_id ?? '#MG-' . str_pad($member->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            @php $type = strtolower($member->membership_type ?? 'standard'); @endphp
                            <span class="badge badge-{{ $type === 'premium' ? 'premium' : ($type === 'pelajar/mahasiswa' ? 'pelajar' : 'standard') }}">
                                {{ strtoupper($member->membership_type ?? 'STANDARD') }}
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $member->status ?? 'active' }}">
                                ● {{ ucfirst($member->status ?? 'Active') }}
                            </span>
                        </td>
                        <td style="color:var(--text-muted); font-size:12px;">
                            {{ $member->created_at->format('d M Y') }}
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('admin.members.show', $member) }}" class="act-btn" title="Kelola">
                                    <i class="ti ti-eye"></i>
                                </a>
                                <a href="{{ route('admin.members.edit', $member) }}" class="act-btn" title="Edit">
                                    <i class="ti ti-edit"></i>
                                </a>
                                <form id="delete-member-{{ $member->id }}"
                                      method="POST"
                                      action="{{ route('admin.members.destroy', $member) }}"
                                      style="display:none">
                                    @csrf @method('DELETE')
                                </form>
                                <button type="button"
                                        class="act-btn danger btn-delete-trigger"
                                        data-form="delete-member-{{ $member->id }}"
                                        data-type="member"
                                        data-name="{{ $member->name }}"
                                        data-email="{{ $member->email }}"
                                        data-member-id="{{ $member->member_id ?? '' }}"
                                        title="Hapus">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="ti ti-users"></i>
                                <p>Belum ada anggota terdaftar.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <span class="pag-info">
                {{ $members->firstItem() }}–{{ $members->lastItem() }} dari {{ $members->total() }} anggota
            </span>
            <div class="pagination-pages">
                @if($members->onFirstPage())
                    <span class="page-btn" style="opacity:0.4; pointer-events:none;"><i class="ti ti-chevron-left" style="font-size:12px;"></i></span>
                @else
                    <a href="{{ $members->previousPageUrl() }}" class="page-btn">
                        <i class="ti ti-chevron-left" style="font-size:12px;"></i>
                    </a>
                @endif

                @foreach($members->getUrlRange(1, $members->lastPage()) as $page => $url)
                    <a href="{{ $url }}" class="page-btn {{ $page == $members->currentPage() ? 'active' : '' }}">
                        {{ $page }}
                    </a>
                @endforeach

                @if($members->hasMorePages())
                    <a href="{{ $members->nextPageUrl() }}" class="page-btn">
                        <i class="ti ti-chevron-right" style="font-size:12px;"></i>
                    </a>
                @else
                    <span class="page-btn" style="opacity:0.4; pointer-events:none;"><i class="ti ti-chevron-right" style="font-size:12px;"></i></span>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection
