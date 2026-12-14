@extends('layouts.app')

@section('title', 'Daftar Kegiatan Ekstrakurikuler — EkskulHub')

@section('content')
<section class="py-5 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #312e81 100%);">
    <div class="container py-3">
        <span class="badge bg-info bg-opacity-25 text-info rounded-pill px-3 py-2 mb-2">KATALOG LENGKAP</span>
        <h1 class="fw-bold mb-2">Daftar Kegiatan Ekstrakurikuler</h1>
        <p class="text-light text-opacity-75 mb-0">
            Klik pada kartu kegiatan untuk melihat detail lengkap jadwal, pembina, dan deskripsi program.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container py-2">
        <!-- Form Filter & Pencarian -->
        <form action="{{ route('publik.ekskul') }}" method="GET" class="row g-3 mb-4 align-items-center">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control rounded-3 py-2" placeholder="Cari nama kegiatan, hari, atau pembina...">
            </div>
            <div class="col-md-3">
                <select name="hari" class="form-select rounded-3 py-2">
                    <option value="">Semua Hari</option>
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                        <option value="{{ $hari }}" {{ request('hari') == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2 justify-content-md-between align-items-center">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-modern btn-sm px-3 py-2">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    @if(request()->filled('search') || request()->filled('hari'))
                        <a href="{{ route('publik.ekskul') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2">Reset</a>
                    @endif
                </div>
                <span class="text-muted small">Total: <strong>{{ $ekskuls->total() }}</strong> kegiatan</span>
            </div>
        </form>

        <!-- Grid 6 Kartu per Slide -->
        <div class="row g-4">
            @forelse($ekskuls as $item)
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('publik.ekskul.show', $item->id_kegiatan) }}" class="text-decoration-none text-dark d-block h-100">
                        <div class="card card-modern h-100 overflow-hidden bg-white">
                            <div style="height: 210px; overflow: hidden; background: #e2e8f0; position: relative;">
                                @if($item->gambar)
                                    <img src="{{ asset($item->gambar) }}" class="w-100 h-100 object-fit-cover" alt="{{ $item->nama_kegiatan }}">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                        <i class="bi bi-image fs-1"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge-soft-indigo small">
                                        <i class="bi bi-calendar-event me-1"></i> {{ $item->hari }}
                                    </span>
                                    <span class="text-muted small fw-medium">
                                        <i class="bi bi-clock me-1"></i> {{ $item->waktu }}
                                    </span>
                                </div>
                                <h5 class="card-title fw-bold mb-2 text-dark">{{ $item->nama_kegiatan }}</h5>
                                <p class="card-text text-muted small flex-grow-1">
                                    {{ Str::limit($item->deskripsi ?? 'Kegiatan pengembangan minat dan bakat mahasiswa secara terjadwal.', 105) }}
                                </p>
                                <hr class="my-3 opacity-10">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                                            <i class="bi bi-person-badge-fill"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block" style="font-size: 0.7rem;">Pembina</small>
                                            <span class="fw-semibold small">{{ $item->pembina }}</span>
                                        </div>
                                    </div>
                                    <span class="text-primary small fw-semibold">
                                        Detail <i class="bi bi-arrow-right"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-folder-x display-4 text-muted"></i>
                    <p class="mt-2 text-muted">Tidak ditemukan kegiatan ekstrakurikuler yang sesuai.</p>
                </div>
            @endforelse
        </div>

        <!-- Navigasi Slide / Pagination (Muncul otomatis jika lebih dari 6 data) -->
        @if($ekskuls->hasPages())
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-5 pt-3 border-top gap-3">
                <small class="text-muted">
                    Menampilkan <strong>{{ $ekskuls->firstItem() }}</strong> – <strong>{{ $ekskuls->lastItem() }}</strong> dari <strong>{{ $ekskuls->total() }}</strong> kegiatan
                </small>
                <div>
                    {{ $ekskuls->links() }}
                </div>
            </div>
        @endif
    </div>
</section>
@endsection