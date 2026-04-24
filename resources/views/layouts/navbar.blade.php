<nav class="navbar navbar-expand-lg fixed-top navbar-modern">
    <div class="container-fluid flex-nowrap">
        <button id="toggleSidebar" class="btn btn-light border-0 me-2 flex-shrink-0">
            <i class="bi bi-list fs-4"></i>
        </button>

        <span class="navbar-brand fw-bold text-truncate mb-0">
            <span class="d-none d-sm-inline">Perpustakaan Sekolah Digital</span>
            <span class="d-inline d-sm-none">Perpustakaan</span>
        </span>

        <div class="ms-auto d-flex align-items-center gap-2 gap-sm-3 flex-shrink-0">

            @if(auth()->user()->role === 'peminjam')
            <a class="nav-notif" href="{{ route('peminjam.notifikasi.index') }}">
                <span class="notif-icon">
                    <i class="bi bi-bell fs-5"></i>

                    @if(($unreadNotifCount ?? 0) > 0)
                    <span class="notif-badge">
                        {{ $unreadNotifCount > 9 ? '9+' : $unreadNotifCount }}
                    </span>
                    @endif
                </span>
            </a>
            @endif

            <button class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold" onclick="document.getElementById('logout-form').submit()">
                Logout
            </button>

        </div>
    </div>
</nav>