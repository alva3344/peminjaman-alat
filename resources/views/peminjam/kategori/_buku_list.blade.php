<div class="row g-4">

    @foreach ($bukus as $buku)
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100 transition-all overflow-hidden">

            <div class="position-relative">
                <div class="bg-light p-4 text-center">
                    <img src="{{ asset('storage/'.$buku->gambar) }}" 
                         class="rounded-3 shadow-lg" 
                         width="120" height="170"
                         style="object-fit:cover; transform: rotate(-2deg);">
                </div>
                @if($buku->stok <= 2 && $buku->stok > 0)
                <span class="position-absolute top-0 end-0 m-3 badge bg-danger rounded-pill">
                    Sisa {{ $buku->stok }}
                </span>
                @endif
            </div>

            <div class="card-body p-4 d-flex flex-column">

                <h6 class="fw-bold mb-1 text-dark text-truncate" title="{{ $buku->judul }}">{{ $buku->judul }}</h6>
                <p class="small text-muted mb-3">{{ $buku->penulis }}</p>

                <div class="mb-4">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-box-seam text-primary"></i>
                        <span class="small text-secondary">Stok: <strong>{{ $buku->stok }}</strong></span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-wallet2 text-success"></i>
                        <span class="small text-secondary">Denda: <strong>Rp {{ number_format($buku->denda_per_hari) }}</strong></span>
                    </div>
                </div>

                <div class="mt-auto">
                    @if ($buku->stok > 0)
                    <a href="{{ route('peminjam.peminjaman.create', $buku->id) }}" 
                       class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">
                        Pinjam Buku
                    </a>
                    @else
                    <button class="btn btn-light w-100 rounded-pill py-2 fw-semibold text-muted" disabled>
                        <i class="bi bi-x-circle me-1"></i> Stok Habis
                    </button>
                    @endif
                </div>

            </div>

        </div>
    </div>
    @endforeach

</div>

<div class="d-flex flex-wrap justify-content-between align-items-center mt-5 pt-3 border-top">
    <div class="small text-muted">
        @if($bukus->count())
        Menampilkan <strong>{{ $bukus->firstItem() }}-{{ $bukus->lastItem() }}</strong> dari <strong>{{ $bukus->total() }}</strong> buku
        @else
        Menampilkan 0 data
        @endif
    </div>
    <div>
        {{ $bukus->links('vendor.pagination.custom') }}
    </div>
</div>