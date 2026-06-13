@extends('layouts.admin')

@section('content')

<div class="content-area">
    <!-- Page Header -->
    <div class="page-header">
      <div class="page-header-text">
        <h1 class="page-title">Daftar Koleksi Buku</h1>
        <p class="page-subtitle">Kelola arsip perpustakaan digital Anda dengan presisi. Tambahkan buku baru,<br>perbarui data stok, atau kelola kategori koleksi dari satu pusat kendali.</p>
      </div>
      <a href="sipusidigi-tambah-buku.html" class="btn-add">
        <span class="btn-add-icon">+</span>
        <span>Tambah Buku<br>Baru</span>
      </a>
    </div>

    <!-- Table Card -->
    <div class="table-card">
      <!-- Toolbar -->
      <div class="toolbar">
        <div class="toolbar-left">
          <button class="toolbar-btn" id="filterBtn" onclick="openModal('filterModal')">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
            Filter Kategori
          </button>
          <button class="toolbar-btn" id="sortBtn" onclick="openModal('sortModal')">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
            Urutkan
          </button>
        </div>
        <div class="toolbar-info" id="toolbarInfo">Menampilkan <strong>1 - 10</strong> dari <strong>1,248</strong> buku</div>
      </div>

      <!-- Table -->
      <div class="table-wrapper">
        <table id="bookTable">
          <thead>
            <tr>
              <th class="td-cover">Cover</th>
              <th>Judul &amp; Penulis</th>
              <th class="td-isbn-h">ISBN</th>
              <th class="td-cat-h center">Kategori</th>
              <th class="center">Stok</th>
              <th class="right">Aksi</th>
            </tr>
          </thead>
          <tbody id="tableBody"></tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="pagination" id="paginationWrapper">
        <button class="btn-page-nav" id="prevBtn" onclick="changePage(currentPage-1)" disabled>Sebelumnya</button>
        <div class="pagination-pages" id="pageButtons"></div>
        <button class="btn-page-nav" id="nextBtn" onclick="changePage(currentPage+1)">Berikutnya</button>
      </div>
    </div>

  </div>

@endsection