@if($kategoris->count())
<div class="row g-4">

    @foreach ($kategoris as $kategori)
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100 transition-all">

            <div class="card-body p-4 d-flex flex-column">

                <div class="mb-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-4 d-inline-block mb-3">
                        <i class="bi bi-folder2 text-primary fs-4"></i>
                    </div>
                    <h5 class="fw-bold mb-1 text-dark">{{ $kategori->nama_kategori }}</h5>
                    <p class="text-muted small mb-0 line-clamp-2" style="min-height: 2.5rem;">
                        {{ $kategori->keterangan ?? 'Temukan koleksi buku dalam kategori ini.' }}
                    </p>
                </div>

                <div class="mt-auto">
                    <div class="d-flex align-items-center justify-content-between mb-3 bg-light p-2 rounded-3">
                        <span class="small text-secondary fw-medium">Tersedia</span>
                        <span class="badge bg-white text-primary border border-primary border-opacity-10 rounded-pill">
                            {{ $kategori->total_stok }} Buku
                        </span>
                    </div>

                    <a href="{{ route('peminjam.kategori.show', $kategori->id) }}" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">
                        Jelajahi <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

            </div>

        </div>
    </div>
    @endforeach

</div>
@else
<div class="text-center text-muted py-5">
    <i class="bi bi-search fs-1 mb-3 d-block"></i>
    <p>Tidak ada kategori yang ditemukan</p>
</div>
@endif

<div class="d-flex flex-wrap justify-content-between align-items-center mt-5 pt-3 border-top">
    <div class="small text-muted">
        @if($kategoris->count())
        Menampilkan <strong>{{ $kategoris->firstItem() }}-{{ $kategoris->lastItem() }}</strong> dari <strong>{{ $kategoris->total() }}</strong> kategori
        @else
        Menampilkan 0 data
        @endif
    </div>
    <div>
        {{ $kategoris->links('vendor.pagination.custom') }}
    </div>
</div>