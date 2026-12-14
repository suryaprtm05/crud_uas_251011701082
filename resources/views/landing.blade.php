@extends('layouts.app')

@section('title', 'Beranda — EkskulHub Portal Kegiatan Ekstrakurikuler')

@section('content')
<!-- Hero Section -->
<section class="py-5 text-white" style="background: radial-gradient(circle at top right, #312e81, #0f172a 65%);">
    <div class="container py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-25 rounded-pill px-3 py-2 mb-3">
                    <i class="bi bi-stars me-1"></i> Portal Resmi Pengembangan Bakat & Minat
                </span>
                <h1 class="display-5 fw-extrabold mb-3" style="letter-spacing: -0.02em;">
                    Temukan Komunitas & <span class="text-info">Kegiatan Ekstrakurikuler</span> Terbaikmu.
                </h1>
                <p class="lead text-light text-opacity-75 mb-4">
                    Jelajahi jadwal latihan rutin, pembina profesional, serta berbagai unit kegiatan untuk mengasah potensi akademik maupun non-akademik.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('publik.ekskul') }}" class="btn btn-primary-modern px-4 py-2">
                        Lihat Semua Kegiatan <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="{{ route('profil') }}" class="btn btn-outline-light rounded-3 px-4 py-2">
                        Profil UKM
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <div class="p-4 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-10">
                    <div class="row g-3 text-start">
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-dark bg-opacity-50">
                                <h3 class="fw-bold text-info mb-0">{{ $totalEkskul }}</h3>
                                <small class="text-light text-opacity-75">Total Kegiatan Aktif</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-dark bg-opacity-50">
                                <h3 class="fw-bold text-warning mb-0">100%</h3>
                                <small class="text-light text-opacity-75">Terjadwal & Terbina</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Preview Kegiatan Unggulan -->
<section class="py-5">
    <div class="container py-2">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
            <div>
                <span class="badge-soft-indigo small mb-2 d-inline-block">KEGIATAN UNGGULAN</span>
                <h2 class="fw-bold mb-1">Pilihan Kegiatan Populer</h2>
                <p class="text-muted mb-0">Klik pada kartu kegiatan untuk melihat informasi lengkap jadwal dan pembina.</p>
            </div>
            <a href="{{ route('publik.ekskul') }}" class="btn btn-outline-primary rounded-3 fw-semibold">
                Lihat Seluruh {{ $totalEkskul }} Kegiatan <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success rounded-3">{{ session('success') }}</div>
        @endif

        <div class="row g-4">
            @foreach($ekskuls as $item)
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('publik.ekskul.show', $item->id_kegiatan) }}" class="text-decoration-none text-dark d-block h-100">
                        <div class="card card-modern h-100 overflow-hidden bg-white">
                            <div style="height: 210px; overflow: hidden; background: #e2e8f0;">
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
            @endforeach
        </div>
    </div>
</section>
@endsection