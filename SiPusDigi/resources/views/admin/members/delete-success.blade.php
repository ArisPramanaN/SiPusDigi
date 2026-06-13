@extends('layouts.admin')
@section('title', 'Berhasil Dihapus')

@section('content')
<div class="content-area">
    <div class="success-page">
        <div class="success-page-inner">

            <div class="success-icon-wrap">
                <div class="success-icon">
                    <i class="ti ti-check"></i>
                </div>
            </div>

            <h1 class="success-title">Berhasil!</h1>
            <p class="success-subtitle">
                Anggota berhasil dihapus dari basis data perpustakaan digital Anda.
            </p>

            <div class="success-card">
                <div class="success-card-top">
                    <div class="success-item-preview">
                        <div class="success-member-avatar">
                            {{ strtoupper(substr($member['name'], 0, 2)) }}
                        </div>
                        <div class="success-item-info">
                            <span class="success-item-tag">{{ strtoupper($member['membership_type'] ?? 'REGULER') }}</span>
                            <div class="success-item-meta">{{ $member['member_id'] ?? '-' }}</div>
                            <div class="success-item-name">{{ $member['name'] }}</div>
                            <div class="success-item-sub">{{ $member['email'] }}</div>
                        </div>
                    </div>
                </div>
                <div class="success-card-footer">
                    <span class="success-card-footer-text">
                        Status Terakhir: <strong>{{ ucfirst($member['status'] ?? 'active') }}</strong>
                    </span>
                    <div class="success-card-footer-icon">
                        <i class="ti ti-user-check"></i>
                    </div>
                </div>
            </div>

            <div class="success-actions">
                <a href="{{ route('admin.members.index') }}" class="btn-navy">
                    <i class="ti ti-users"></i> Kembali ke Daftar
                </a>
            </div>

        </div>
    </div>
</div>

@include('components.admin-footer')
@endsection
