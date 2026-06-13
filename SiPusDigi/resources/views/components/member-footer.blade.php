<footer class="loan-footer">
    <div class="loan-footer-inner">
        <div class="loan-footer-grid">
            <div>
                <div class="loan-footer-brand">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" onerror="this.style.display='none'">
                    <span>SIPusDiGi</span>
                </div>
                <p class="loan-footer-desc">Menghubungkan masyarakat dengan pengetahuan melalui teknologi digital yang inklusif dan mudah diakses.</p>
                <div class="loan-footer-socials">
                    <a href="#" aria-label="Website"><i class="ti ti-world"></i></a>
                    <a href="#" aria-label="Bagikan"><i class="ti ti-share"></i></a>
                    <a href="#" aria-label="Mobile"><i class="ti ti-device-mobile"></i></a>
                </div>
            </div>
            <div>
                <h4 class="loan-footer-col-title">Menu Utama</h4>
                <ul class="loan-footer-links">
                    <li><a href="{{ route('books.index') }}">Daftar Buku</a></li>
                    <li><a href="{{ route('rak-buku.index') }}">Peminjaman &amp; Pengembalian</a></li>
                    <li><a href="{{ route('register') }}">Registrasi Anggota</a></li>
                    <li><a href="{{ route('reviews.index') }}">Rating Buku</a></li>
                </ul>
            </div>
            <div>
                <h4 class="loan-footer-col-title">Dukungan</h4>
                <ul class="loan-footer-links">
                    <li><a href="{{ route('home') }}#about">About</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h4 class="loan-footer-col-title">Newsletter</h4>
                <p class="loan-footer-nl-text">Dapatkan info buku terbaru setiap bulannya.</p>
                <div class="loan-footer-nl-row">
                    <input type="email" placeholder="Email kamu...">
                    <button type="button">Daftar</button>
                </div>
            </div>
        </div>
        <div class="loan-footer-bottom">
            <span>&copy; {{ date('Y') }} SIPusDiGi — Kelompok 7 Digital Library Project.</span>
            <span>Dibuat dengan <span class="heart">&#9829;</span> untuk Literasi Indonesia</span>
        </div>
    </div>
</footer>
