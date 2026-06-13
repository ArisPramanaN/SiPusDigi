<footer class="footer">
    <div class="footer-grid">
        <div>
            <div class="footer-brand-title">
                <svg width="28" height="28" viewBox="0 0 430 430" fill="none">
                    <rect x="30" y="20" width="330" height="370" rx="32" fill="none" stroke="white" stroke-width="36" opacity="0.8"/>
                    <rect x="360" y="60" width="36" height="320" rx="16" fill="white" opacity="0.8"/>
                    <circle cx="195" cy="195" r="62" fill="#FF6B4A"/>
                </svg>
                <span class="footer-brand-name">SIPusDiGi</span>
            </div>
            <p class="footer-brand-desc">Sistem Informasi Perpustakaan Digital Generasi Indonesia. Mengelola koleksi buku dan anggota dengan mudah.</p>
            <div class="footer-social">
                <a href="#" class="footer-social-btn" aria-label="Website"><i class="ti ti-world"></i></a>
                <a href="#" class="footer-social-btn" aria-label="Instagram"><i class="ti ti-brand-instagram"></i></a>
                <a href="#" class="footer-social-btn" aria-label="Email"><i class="ti ti-mail"></i></a>
            </div>
        </div>
        <div>
            <div class="footer-col-title">Menu Utama</div>
            <div class="footer-links">
                <a href="{{ route('admin.books.index') }}" class="footer-link">Daftar Buku</a>
                <a href="{{ route('admin.members.index') }}" class="footer-link">Kelola Anggota</a>
                <a href="{{ route('admin.dashboard') }}" class="footer-link">Dashboard</a>
            </div>
        </div>
        <div>
            <div class="footer-col-title">Dukungan</div>
            <div class="footer-links">
                <a href="#" class="footer-link">Tentang Kami</a>
                <a href="#" class="footer-link">Kebijakan Privasi</a>
                <a href="#" class="footer-link">Syarat Layanan</a>
                <a href="#" class="footer-link">Hubungi Kami</a>
            </div>
        </div>
        <div>
            <div class="footer-col-title">Newsletter</div>
            <div class="footer-newsletter-input-row">
                <input type="email" class="footer-newsletter-input" placeholder="Email kamu...">
                <button type="button" class="footer-newsletter-btn">Daftar</button>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <span class="footer-copy">&copy; {{ date('Y') }} SIPusDiGi. All rights reserved.</span>
        <span class="footer-credit">Dibuat dengan <span class="heart">&#9829;</span> untuk Literasi Indonesia</span>
    </div>
</footer>
