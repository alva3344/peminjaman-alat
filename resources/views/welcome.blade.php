<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Digital - Platform Literasi Modern</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ time() }}">
</head>

<body>
    <nav class="navbar" id="navbar">
        <a href="/" class="brand">
            <i class="bi bi-book-half"></i>
            <span>PERPUSTAKAAN SEKOLAH DIGITAL</span>
        </a>

        <div class="nav-links">
            @auth
            <a href="{{ url('/dashboard') }}" class="nav-link btn-nav">Dashboard</a>
            @else
            <a href="{{ route('login') }}" class="nav-link">Log In</a>
            @if (Route::has('register'))
            <a href="{{ route('register') }}" class="nav-link btn-nav">Gabung Sekarang</a>
            @endif
            @endauth
        </div>
    </nav>

    <main class="hero">
        <div class="hero-content text-center">
            <h1>Buka Jendela Dunia Melalui <span>Literasi Digital</span></h1>
            <p style="margin: 0 auto 2.5rem;">Kelola dan pinjam koleksi buku sekolah dengan lebih praktis, cepat, dan modern dalam satu genggaman platform digital kami.</p>

            <div class="hero-btns" style="justify-content: center;">
                @auth
                <a href="{{ url('/dashboard') }}" class="btn btn-main">Mulai Membaca</a>
                @else
                <a href="{{ route('login') }}" class="btn btn-main">Mulai Eksplorasi</a>
                <a href="{{ route('register') }}" class="btn btn-outline">Lihat Koleksi</a>
                @endauth
            </div>
        </div>
    </main>

    <section class="features">
        <div class="section-title">
            <h2>Layanan Unggulan Kami</h2>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-search"></i></div>
                <h3>Pencarian Cerdas</h3>
                <p>Cari buku berdasarkan judul, penulis, atau kategori dengan hasil pencarian yang instan dan akurat.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-clock-history"></i></div>
                <h3>Monitoring Real-time</h3>
                <p>Pantau status peminjaman dan jadwal pengembalian buku Anda kapan saja tanpa takut terlambat.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                <h3>Sistem Terintegrasi</h3>
                <p>Data peminjaman dan denda yang terhitung secara otomatis dengan tingkat keamanan data yang tinggi.</p>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-content">
            <div class="footer-brand">
                <h4>PERPUSTAKAAN SEKOLAH DIGITAL</h4>
                <p>Platform sistem perpustakaan sekolah digital untuk <br> masa depan literasi sekolah.</p>
            </div>
            
            <div class="footer-links-wrapper">
                <div class="footer-links">
                    <h5>Navigasi</h5>
                    <ul>
                        <li><a href="#">Beranda</a></li>
                        <li><a href="#">Tentang Kami</a></li>
                        <li><a href="#">Kontak</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h5>Bantuan</h5>
                    <ul>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Panduan</a></li>
                        <li><a href="#">Syarat</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Perpustakaan Sekolah Digital. Developed with ❤️ for better education.</p>
        </div>
    </footer>

    <script>
        window.addEventListener('scroll', function() {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });
    </script>
</body>

</html>
