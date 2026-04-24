@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="page-header mb-4">
    <h3 class="mb-1">Profil Saya</h3>
    <p class="mb-0">Kelola informasi akun dan keamanan</p>
</div>

@if (session('success'))
<div class="alert alert-success mb-3">
    {{ session('success') }}
</div>
@endif

@if ($errors->any())
<div class="alert alert-danger mb-3">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row g-4">

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="d-flex align-items-center gap-2 mb-4">
                    <div class="bg-primary bg-opacity-10 p-2 rounded-3">
                        <i class="bi bi-person-badge text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-0 text-dark">Informasi Akun</h5>
                </div>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                            value="{{ old('nama', $user->nama) }}">

                        @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Username</label>
                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                            value="{{ old('username', $user->username) }}">

                        @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-muted">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}">

                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>

                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="d-flex align-items-center gap-2 mb-4">
                    <div class="bg-danger bg-opacity-10 p-2 rounded-3">
                        <i class="bi bi-shield-lock text-danger"></i>
                    </div>
                    <h5 class="fw-bold mb-0 text-dark">Keamanan Akun</h5>
                </div>

                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Password Lama</label>
                        <input type="password" name="current_password"
                            class="form-control @error('current_password') is-invalid @enderror" placeholder="Masukkan password saat ini">

                        @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Password Baru</label>
                        <input type="password" name="new_password"
                            class="form-control @error('new_password') is-invalid @enderror" placeholder="Minimal 8 karakter">

                        @error('new_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-muted">Konfirmasi Password</label>
                        <input type="password" name="new_password_confirmation" class="form-control" placeholder="Ulangi password baru">
                    </div>

                    <button class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">
                        <i class="bi bi-key me-1"></i> Update Password
                    </button>

                </form>
            </div>
        </div>
    </div>

</div>

@if($user->role === 'peminjam')
<div class="card border-0 shadow-sm mt-4">
    <div class="card-body p-4">

        <div class="d-flex align-items-center gap-2 mb-4">
            <div class="bg-success bg-opacity-10 p-2 rounded-3">
                <i class="bi bi-person-lines-fill text-success"></i>
            </div>
            <h5 class="fw-bold mb-0 text-dark">Profil Siswa</h5>
        </div>

        <form action="{{ route('profile.siswa.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="text-center mb-5">
                <div class="position-relative d-inline-block">
                    <img src="{{ optional($user->profilSiswa)->foto ? asset('storage/'.$user->profilSiswa->foto) : asset('storage/profil/default.png') }}"
                        class="foto-profile mb-3">
                    <span class="position-absolute bottom-0 end-0 bg-white shadow-sm rounded-circle p-2 border" style="transform: translate(-10px, -20px);">
                        <i class="bi bi-camera text-primary"></i>
                    </span>
                </div>

                <div class="mx-auto mt-2" style="max-width:300px">
                    <input type="file" name="foto" class="form-control form-control-sm">
                    <small class="text-muted mt-1 d-block">Format: JPG, PNG, WEBP (Maks 2MB)</small>
                </div>

                <div class="mt-3">
                    @php
                    $status = optional($user->profilSiswa->dataSiswa ?? null)->status;
                    @endphp

                    <span class="badge {{ $status === 'aktif' ? 'bg-success' : 'bg-secondary' }} rounded-pill px-3 py-2">
                        Status Siswa: {{ ucfirst($status ?? 'Tidak diketahui') }}
                    </span>
                </div>
            </div>

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="form-label small fw-semibold text-muted">NISN</label>
                    <input type="text" name="nisn" id="nisn" class="form-control @error('nisn') is-invalid @enderror"
                        value="{{ old('nisn', optional($user->profilSiswa)->nisn) }}" placeholder="Masukkan 10 digit NISN">

                    @error('nisn')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold text-muted">Nama Lengkap (Sesuai Data)</label>
                    <input type="text" id="nama" class="form-control bg-light"
                        value="{{ optional($user->profilSiswa->dataSiswa ?? null)->nama }}" readonly>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold text-muted">Kelas</label>
                    <input type="text" id="kelas" class="form-control bg-light"
                        value="{{ optional($user->profilSiswa->dataSiswa ?? null)->kelas }}" readonly>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold text-muted">Jurusan</label>
                    <input type="text" id="jurusan" class="form-control bg-light"
                        value="{{ optional($user->profilSiswa->dataSiswa ?? null)->jurusan }}" readonly>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold text-muted">No HP</label>
                    <input type="text" name="no_hp" class="form-control"
                        value="{{ old('no_hp', optional($user->profilSiswa)->no_hp) }}" placeholder="Contoh: 0812...">
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold text-muted">No HP Orang Tua</label>
                    <input type="text" name="no_hp_ortu" class="form-control"
                        value="{{ old('no_hp_ortu', optional($user->profilSiswa)->no_hp_ortu) }}" placeholder="Nomor darurat">
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold text-muted">Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control"
                        rows="3" placeholder="Alamat tinggal saat ini">{{ old('alamat', optional($user->profilSiswa)->alamat) }}</textarea>
                </div>

                <div class="col-12 mt-4 text-end">
                    <button class="btn btn-primary px-5 rounded-pill py-2 fw-semibold">
                        <i class="bi bi-check2-all me-1"></i> Simpan Profil Siswa
                    </button>
                </div>

            </div>

        </form>

    </div>
</div>
@endif

@push('scripts')
<script>
document.getElementById('nisn')?.addEventListener('keyup', function() {
    let nisn = this.value;

    if (nisn.length >= 5) {
        fetch(`/get-siswa/${nisn}`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('nama').value = data?.nama ?? '';
                document.getElementById('kelas').value = data?.kelas ?? '';
                document.getElementById('jurusan').value = data?.jurusan ?? '';
            });
    }
});

document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function() {
        let btn = this.querySelector('button[type="submit"]');
        if (btn) {
            btn.disabled = true;
            btn.innerText = 'Menyimpan...';
        }
    });
});
</script>
@endpush

@endsection