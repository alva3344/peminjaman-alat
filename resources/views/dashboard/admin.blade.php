<div class="page-header mb-4">
    <h3 class="fw-bold">Dashboard Admin</h3>
    <p>Ringkasan data sistem perpustakaan digital</p>
</div>

<div class="row g-4">

    <div class="col-6 col-md-4 col-xl-3">
        <div class="card border-0 shadow-sm overflow-hidden h-100">
            <div class="card-body p-3 p-xl-4">
                <div class="d-flex align-items-center justify-content-between mb-2 mb-xl-3 gap-1">
                    <div class="bg-primary bg-opacity-10 p-2 p-xl-3 rounded-4">
                        <i class="bi bi-people text-primary fs-5 fs-xl-4"></i>
                    </div>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill text-truncate px-2" style="max-width: 65px; font-size: 0.7rem;">Total</span>
                </div>
                <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.85rem; line-height: 1.3;">Total User</h6>
                <h3 class="fw-bold mb-0">{{ $totalUser ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-4 col-xl-3">
        <div class="card border-0 shadow-sm overflow-hidden h-100">
            <div class="card-body p-3 p-xl-4">
                <div class="d-flex align-items-center justify-content-between mb-2 mb-xl-3 gap-1">
                    <div class="bg-success bg-opacity-10 p-2 p-xl-3 rounded-4">
                        <i class="bi bi-book text-success fs-5 fs-xl-4"></i>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill text-truncate px-2" style="max-width: 65px; font-size: 0.7rem;">Koleksi</span>
                </div>
                <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.85rem; line-height: 1.3;">Total Buku</h6>
                <h3 class="fw-bold mb-0">{{ $totalBuku ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-4 col-xl-3">
        <div class="card border-0 shadow-sm overflow-hidden h-100">
            <div class="card-body p-3 p-xl-4">
                <div class="d-flex align-items-center justify-content-between mb-2 mb-xl-3 gap-1">
                    <div class="bg-warning bg-opacity-10 p-2 p-xl-3 rounded-4">
                        <i class="bi bi-check2-circle text-warning fs-5 fs-xl-4"></i>
                    </div>
                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill text-truncate px-2" style="max-width: 65px; font-size: 0.7rem;">Aktif</span>
                </div>
                <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.85rem; line-height: 1.3;">Peminjaman Aktif</h6>
                <h3 class="fw-bold mb-0">{{ $peminjamanAktif ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-4 col-xl-3">
        <div class="card border-0 shadow-sm overflow-hidden h-100">
            <div class="card-body p-3 p-xl-4">
                <div class="d-flex align-items-center justify-content-between mb-2 mb-xl-3 gap-1">
                    <div class="bg-danger bg-opacity-10 p-2 p-xl-3 rounded-4">
                        <i class="bi bi-clock-history text-danger fs-5 fs-xl-4"></i>
                    </div>
                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill text-truncate px-2" style="max-width: 65px; font-size: 0.7rem;">Pending</span>
                </div>
                <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.85rem; line-height: 1.3;">Menunggu Approval</h6>
                <h3 class="fw-bold mb-0">{{ $menungguApproval ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-4 col-xl-3">
        <div class="card border-0 shadow-sm overflow-hidden h-100">
            <div class="card-body p-3 p-xl-4">
                <div class="d-flex align-items-center justify-content-between mb-2 mb-xl-3 gap-1">
                    <div class="bg-info bg-opacity-10 p-2 p-xl-3 rounded-4">
                        <i class="bi bi-arrow-return-left text-info fs-5 fs-xl-4"></i>
                    </div>
                    <span class="badge bg-info bg-opacity-10 text-info rounded-pill text-truncate px-2" style="max-width: 65px; font-size: 0.7rem;">Hari Ini</span>
                </div>
                <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.85rem; line-height: 1.3;">Pengembalian</h6>
                <h3 class="fw-bold mb-0">{{ $pengembalianHariIni ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-4 col-xl-3">
        <div class="card border-0 shadow-sm overflow-hidden h-100">
            <div class="card-body p-3 p-xl-4">
                <div class="d-flex align-items-center justify-content-between mb-2 mb-xl-3 gap-1">
                    <div class="bg-secondary bg-opacity-10 p-2 p-xl-3 rounded-4">
                        <i class="bi bi-activity text-secondary fs-5 fs-xl-4"></i>
                    </div>
                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill text-truncate px-2" style="max-width: 65px; font-size: 0.7rem;">Log</span>
                </div>
                <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.85rem; line-height: 1.3;">Log Aktivitas</h6>
                <h3 class="fw-bold mb-0">{{ $totalLog ?? 0 }}</h3>
            </div>
        </div>
    </div>

</div>