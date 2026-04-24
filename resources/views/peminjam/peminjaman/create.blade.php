@extends('layouts.app')

@section('title', 'Ajukan Peminjaman Buku')

@section('content')
<div class="page-header mb-4">
    <h3 class="mb-1">Ajukan Peminjaman Buku</h3>
    <p class="mb-0">Isi data peminjaman buku dengan benar</p>
</div>

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<div class="row g-4">

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100 overflow-hidden text-center">
            <div class="bg-primary bg-opacity-10 p-4 mb-3">
                <img src="{{ asset('storage/'.$buku->gambar) }}" 
                     class="rounded-3 shadow-lg mb-3" 
                     width="140" height="200" 
                     style="object-fit: cover;">
                <h5 class="fw-bold text-dark mb-0 text-truncate px-2">{{ $buku->judul }}</h5>
            </div>
            
            <div class="card-body p-4 pt-0">
                <p class="text-muted small mb-4">{{ $buku->penulis }}</p>

                <div class="bg-light p-3 rounded-4 mb-2">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small text-muted">Stok Tersedia</span>
                        <span class="small fw-bold text-dark">{{ $buku->stok }} Unit</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="small text-muted">Denda Harian</span>
                        <span class="small fw-bold text-danger">Rp {{ number_format($buku->denda_per_hari,0,',','.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <div class="d-flex align-items-center gap-2 mb-4">
                    <div class="bg-primary bg-opacity-10 p-2 rounded-3">
                        <i class="bi bi-calendar-check text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-0 text-dark">Detail Peminjaman</h5>
                </div>

                <form id="formPeminjaman" method="POST" action="{{ route('peminjam.peminjaman.store') }}">
                    @csrf
                    <input type="hidden" name="id_buku" value="{{ $buku->id }}">

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-muted">Tanggal Mulai Pinjam</label>
                            <input type="date" name="tgl_pinjam"
                                class="form-control @error('tgl_pinjam') is-invalid @enderror"
                                value="{{ old('tgl_pinjam', now()->toDateString()) }}" min="{{ now()->toDateString() }}">
                            @error('tgl_pinjam')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-muted">Tanggal Rencana Kembali</label>
                            <input type="date" name="tgl_kembali"
                                class="form-control @error('tgl_kembali') is-invalid @enderror"
                                value="{{ old('tgl_kembali') }}">
                            @error('tgl_kembali')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-muted">Jumlah Buku</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-collection"></i></span>
                                <input type="number" name="qty" class="form-control @error('qty') is-invalid @enderror"
                                    value="{{ old('qty',1) }}" min="1" max="{{ $buku->stok }}">
                            </div>
                            @error('qty')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="d-flex justify-content-end mt-5 gap-2 pt-3 border-top">
                        <a href="{{ route('peminjam.peminjaman.index') }}" class="btn btn-light px-4 rounded-pill fw-semibold">
                            Batal
                        </a>
                        <button id="btnPinjam" class="btn btn-primary px-5 rounded-pill fw-semibold shadow-sm">
                            <i class="bi bi-send me-1"></i> Kirim Pengajuan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

</div>

<script>
document.querySelector('[name="tgl_pinjam"]').addEventListener('change', function() {
    const kembali = document.querySelector('[name="tgl_kembali"]');
    kembali.min = this.value;
    kembali.value = '';
});

document.getElementById('formPeminjaman').addEventListener('submit', function() {
    const btn = document.getElementById('btnPinjam');
    btn.disabled = true;
    btn.innerText = 'Memproses...';
});
</script>

@endsection