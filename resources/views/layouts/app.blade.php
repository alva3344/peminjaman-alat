<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    @auth
    @include('layouts.navbar')
    @include('layouts.sidebar')
    <div id="sidebarOverlay" class="sidebar-overlay"></div>
    @endauth

    <main id="mainContent" class="main-content">
        <div class="container-fluid px-2 px-md-4 py-3">
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
    // Sidebar Toggle Logic
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const body = document.body;

    function toggleSidebar() {
        if (window.innerWidth < 992) {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
            body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
        } else {
            body.classList.toggle('sidebar-collapsed');
            
            // Close collapses if sidebar is collapsed
            if (body.classList.contains('sidebar-collapsed')) {
                document.querySelectorAll('#sidebar .collapse').forEach(el => {
                    bootstrap.Collapse.getOrCreateInstance(el).hide();
                });
            }
        }
    }

    document.getElementById('toggleSidebar')?.addEventListener('click', toggleSidebar);
    overlay?.addEventListener('click', toggleSidebar);

    // Close sidebar on window resize if it's open on mobile
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 992) {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
            body.style.overflow = '';
        }
    });

    document.querySelectorAll('#sidebar [data-bs-toggle="collapse"]').forEach(el => {
        el.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');

            if (sidebar.classList.contains('sidebar-collapsed')) {
                e.preventDefault();
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function() {

        function confirmAction(buttonClass, title, text, confirmColor) {
            document.querySelectorAll(buttonClass).forEach(btn => {
                btn.addEventListener('click', function() {
                    const form = this.closest('form');

                    Swal.fire({
                        title: title,
                        text: text,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: confirmColor,
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        }

        confirmAction('.btn-approve', 'Setujui Peminjaman?', 'Pastikan data sudah benar', '#28a745');
        confirmAction('.btn-reject', 'Tolak Peminjaman?', 'Tindakan ini tidak bisa dibatalkan', '#dc3545');

        // Delete Confirmation
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Hapus data?',
                    text: 'Data yang dihapus tidak dapat dikembalikan!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });

        // Flash Message Handler
        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            timer: 3000,
            showConfirmButton: false
        });
        @endif

        @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: "{{ session('error') }}",
        });
        @endif

    });
    </script>

    @stack('scripts')
</body>

</html>