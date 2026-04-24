<aside id="sidebar" class="sidebar">
    <div class="sidebar-logo">
        <i class="bi bi-book-half text-primary"></i>
        <span>PERPUSTAKAAN SEKOLAH DIGITAL</span>
    </div>

    <div class="sidebar-header px-3 py-3 d-none">
        <span class="sidebar-title">
            {{ ucfirst(auth()->user()->role) }}
        </span>
    </div>

    <ul class="nav flex-column px-2">
        <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}">
                <i class="bi bi-house"></i>
                <span class="menu-text">Dashboard</span>
            </a>
        </li>

        @if(auth()->user()->role === 'admin')
        @php
        $isMasterOpen = request()->is('admin/users*') ||
        request()->is('admin/data_siswa*') ||
        request()->is('admin/kategori*') ||
        request()->is('admin/buku*') ||
        request()->is('admin/peminjaman*') ||
        request()->is('admin/pengembalian*') ||
        request()->is('admin/denda*') ||
        request()->is('admin/laporan*');
        @endphp

        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
                href="#masterMenu" role="button" aria-expanded="{{ $isMasterOpen ? 'true' : 'false' }}"
                aria-controls="masterMenu">

                <span>
                    <i class="bi bi-folder2-open"></i>
                    <span class="menu-text">Master Data</span>
                </span>

                <i class="bi bi-chevron-down small"></i>
            </a>

            <div class="collapse {{ $isMasterOpen ? 'show' : '' }}" id="masterMenu">
                <ul class="nav flex-column mt-1">

                    <li class="nav-item">
                        <a href="{{ url('/admin/users') }}"
                            class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                            <i class="bi bi-people"></i>
                            <span class="menu-text">Manajemen User</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('/admin/data_siswa') }}"
                            class="nav-link {{ request()->is('admin/data_siswa*') ? 'active' : '' }}">
                            <i class="bi bi-person-badge"></i>
                            <span class="menu-text">Data Siswa</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('/admin/kategori') }}"
                            class="nav-link {{ request()->is('admin/kategori*') ? 'active' : '' }}">
                            <i class="bi bi-folder"></i>
                            <span class="menu-text">Kategori Buku</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('/admin/buku') }}"
                            class="nav-link {{ request()->is('admin/buku*') ? 'active' : '' }}">
                            <i class="bi bi-book"></i>
                            <span class="menu-text">Manajemen Buku</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="nav-item">
            <a href="{{ route('admin.peminjaman.index') }}"
                class="nav-link {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                <i class="bi bi-check2-circle"></i>
                <span class="menu-text">Monitoring Peminjaman</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('admin.pengembalian.index') }}"
                class="nav-link {{ request()->routeIs('admin.pengembalian*') ? 'active' : '' }}">
                <i class="bi bi-arrow-return-right"></i>
                <span class="menu-text">Pengembalian Buku</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('admin.denda.index') }}"
                class="nav-link {{ request()->routeIs('admin.denda*') ? 'active' : '' }}">
                <i class="bi bi-cash-stack"></i>
                <span class="menu-text">Data Denda</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('admin.laporan.index') }}"
                class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i>
                <span class="menu-text">Laporan Perpustakaan</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('admin.log_aktivitas.index') }}"
                class="nav-link {{ request()->routeIs('admin.log_aktivitas.*') ? 'active' : '' }}">
                <i class="bi bi-activity"></i>
                <span class="menu-text">Log Aktivitas</span>
            </a>
        </li>
        @endif

        @if(auth()->user()->role === 'peminjam')
        @php
        $isAktivitasOpen = request()->is('peminjam/kategori*') ||
        request()->is('peminjam/peminjaman*') ||
        request()->is('peminjam/denda*');
        @endphp

        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
                href="#aktivitasMenu" aria-expanded="{{ $isAktivitasOpen ? 'true' : 'false' }}">

                <span>
                    <i class="bi bi-grid"></i>
                    <span class="menu-text">Aktivitas</span>
                </span>

                <i class="bi bi-chevron-down small"></i>
            </a>

            <div class="collapse {{ $isAktivitasOpen ? 'show' : '' }}" id="aktivitasMenu">
                <ul class="nav flex-column mt-1">

                    <li class="nav-item">
                        <a href="{{ route('peminjam.kategori.index') }}"
                            class="nav-link {{ request()->routeIs('peminjam.kategori.*') ? 'active' : '' }}">
                            <i class="bi bi-book"></i>
                            <span class="menu-text">Pinjam Buku</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('peminjam.peminjaman.index') }}"
                            class="nav-link {{ request()->routeIs('peminjam.peminjaman.*') ? 'active' : '' }}">
                            <i class="bi bi-clock-history"></i>
                            <span class="menu-text">Monitoring Peminjaman</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('peminjam.denda.index') }}"
                            class="nav-link {{ request()->routeIs('peminjam.denda*') ? 'active' : '' }}">
                            <i class="bi bi-cash-stack"></i>
                            <span class="menu-text">Denda Anda</span>
                        </a>
                    </li>

                </ul>
            </div>
        </li>
        @endif

        <li class="nav-item">
            <a href="{{ route('profile.show') }}"
                class="nav-link {{ request()->routeIs('profile*') ? 'active' : '' }}">
                <i class="bi bi-person"></i>
                <span class="menu-text">Profile</span>
            </a>
        </li>
    </ul>
</aside>