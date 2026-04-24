<div class="page-header mb-4">
    <h3 class="fw-bold">Dashboard Siswa</h3>
    <p>Pantau aktivitas membaca dan peminjaman buku Anda</p>
</div>

<div class="row g-4">

    <div class="col-6 col-md-4 col-xl-3">
        <div class="card border-0 shadow-sm overflow-hidden h-100">
            <div class="card-body p-3 p-xl-4">
                <div class="d-flex align-items-center justify-content-between mb-2 mb-xl-3 gap-1">
                    <div class="bg-success bg-opacity-10 p-2 p-xl-3 rounded-4">
                        <i class="bi bi-journal-text text-success fs-5 fs-xl-4"></i>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill text-truncate px-2" style="max-width: 65px; font-size: 0.7rem;">Total</span>
                </div>
                <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.85rem; line-height: 1.3;">Total Peminjaman</h6>
                <h3 class="fw-bold mb-0">{{ $totalPinjam ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-4 col-xl-3">
        <div class="card border-0 shadow-sm overflow-hidden h-100">
            <div class="card-body p-3 p-xl-4">
                <div class="d-flex align-items-center justify-content-between mb-2 mb-xl-3 gap-1">
                    <div class="bg-warning bg-opacity-10 p-2 p-xl-3 rounded-4">
                        <i class="bi bi-book-half text-warning fs-5 fs-xl-4"></i>
                    </div>
                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill text-truncate px-2" style="max-width: 65px; font-size: 0.7rem;">Aktif</span>
                </div>
                <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.85rem; line-height: 1.3;">Masih Dipinjam</h6>
                <h3 class="fw-bold mb-0">{{ $aktif ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-4 col-xl-3">
        <div class="card border-0 shadow-sm overflow-hidden h-100">
            <div class="card-body p-3 p-xl-4">
                <div class="d-flex align-items-center justify-content-between mb-2 mb-xl-3 gap-1">
                    <div class="bg-primary bg-opacity-10 p-2 p-xl-3 rounded-4">
                        <i class="bi bi-journal-check text-primary fs-5 fs-xl-4"></i>
                    </div>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill text-truncate px-2" style="max-width: 65px; font-size: 0.7rem;">Selesai</span>
                </div>
                <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.85rem; line-height: 1.3;">Sudah Dikembalikan</h6>
                <h3 class="fw-bold mb-0">{{ $selesai ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-4 col-xl-3">
        <div class="card border-0 shadow-sm overflow-hidden h-100">
            <div class="card-body p-3 p-xl-4">
                <div class="d-flex align-items-center justify-content-between mb-2 mb-xl-3 gap-1">
                    <div class="bg-danger bg-opacity-10 p-2 p-xl-3 rounded-4">
                        <i class="bi bi-cash-stack text-danger fs-5 fs-xl-4"></i>
                    </div>
                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill text-truncate px-2" style="max-width: 65px; font-size: 0.7rem;">Denda</span>
                </div>
                <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.85rem; line-height: 1.3;">Total Denda</h6>
                <h3 class="fw-bold mb-0 text-danger">Rp {{ number_format($totalDenda ?? 0, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

</div>