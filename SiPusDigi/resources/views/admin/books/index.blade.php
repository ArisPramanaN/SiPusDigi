@extends('layouts.admin')

@section('title', 'Daftar Koleksi Buku')

@section('content')
<div class="content-area">

    <div class="page-header">
      <div class="page-header-text">
        <h1 class="page-title">Daftar Koleksi Buku</h1>
        <p class="page-subtitle">Kelola arsip perpustakaan digital Anda dengan presisi. Tambahkan buku baru,<br>perbarui data stok, atau kelola kategori koleksi dari satu pusat kendali.</p>
      </div>
      <a href="{{ route('admin.books.create') }}" class="btn-add">
        <span class="btn-add-icon">+</span>
        <span>Tambah Buku<br>Baru</span>
      </a>
    </div>

    @if(session('success'))
    <div class="form-alert" style="background:rgba(16,185,129,0.08); border-color:rgba(16,185,129,0.2); color:#0F6E56; margin-bottom:16px;">
        {{ session('success') }}
    </div>
    @endif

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
        <div class="toolbar-info" id="toolbarInfo">Menampilkan <strong>{{ $books->count() }}</strong> buku</div>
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
          <!-- <tbody id="tableBody"></tbody> -->
           <tbody>
              @forelse($books as $book)
              <tr>
                  <td class="td-cover">
                      <div class="book-cover" style="background:linear-gradient(135deg,#1a3a5c 0%,#1a3a5ccc 100%)">
                          @if($book->cover)
                              <img src="{{ asset('storage/' . $book->cover) }}"
                                  style="width:100%;height:100%;object-fit:cover;">
                          @else
                              <svg class="book-cover-placeholder" width="20" height="20" viewBox="0 0 24 24"
                                  fill="none" stroke="currentColor" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round">
                                  <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                                  <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                              </svg>
                          @endif
                      </div>
                  </td>
                  <td class="td-title">
                      <div class="book-title">{{ $book->judul }}</div>
                      <div class="book-author">{{ $book->pengarang }}</div>
                  </td>
                  <td class="td-isbn">{{ $book->isbn ?? '-' }}</td>
                  <td class="td-category" style="text-align:center">
                      <span class="cat-badge">{{ $book->kategori ?? '-' }}</span>
                  </td>
                  <td style="text-align:center">
                      <span class="stock-num {{ $book->stok <= 5 ? 'low' : '' }}">
                          {{ $book->stok }}
                      </span>
                      @if($book->stok == 0)
                          <div><span class="stock-label-low">Habis</span></div>
                      @elseif($book->stok <= 5)
                          <div><span class="stock-label-low">Hampir Habis</span></div>
                      @endif
                  </td>
                  <td>
                      <div class="action-btns">
                          <a href="{{ route('admin.books.edit', $book->id) }}"
                            class="action-btn edit" title="Edit">
                              <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                  stroke="currentColor" stroke-width="2"
                                  stroke-linecap="round" stroke-linejoin="round">
                                  <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                  <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                              </svg>
                          </a>
                          <form id="delete-book-{{ $book->id }}"
                                action="{{ route('admin.books.destroy', $book->id) }}"
                                method="POST" style="display:none">
                              @csrf
                              @method('DELETE')
                          </form>
                          <button type="button"
                                  class="action-btn delete btn-delete-trigger"
                                  data-form="delete-book-{{ $book->id }}"
                                  data-type="book"
                                  data-name="{{ $book->judul }}"
                                  data-author="{{ $book->pengarang }}"
                                  data-isbn="{{ $book->isbn ?? '' }}"
                                  data-kategori="{{ $book->kategori ?? '' }}"
                                  data-cover="{{ $book->cover ? asset('storage/' . $book->cover) : '' }}"
                                  title="Hapus">
                              <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                  stroke="currentColor" stroke-width="2"
                                  stroke-linecap="round" stroke-linejoin="round">
                                  <polyline points="3 6 5 6 21 6"/>
                                  <path d="M19 6l-1 14H6L5 6"/>
                                  <path d="M10 11v6"/><path d="M14 11v6"/>
                                  <path d="M9 6V4h6v2"/>
                              </svg>
                          </button>
                      </div>
                  </td>
              </tr>
              @empty
              <tr>
                  <td colspan="6" style="text-align:center;padding:40px;color:var(--neutral-light);">
                      Belum ada buku. <a href="{{ route('admin.books.create') }}">Tambah sekarang</a>
                  </td>
              </tr>
              @endforelse
          </tbody>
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