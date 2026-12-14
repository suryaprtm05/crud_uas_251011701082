@extends('layouts.app')

@section('title', $ekskul->nama_kegiatan . ' — Detail Kegiatan EkskulHub')

@section('content')
<section class="py-4 bg-dark text-white border-bottom border-secondary border-opacity-25">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('landing') }}" class="text-info text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('publik.ekskul') }}" class="text-info text-decoration-none">Daftar Ekskul</a></li>
                <li class="breadcrumb-item active text-light text-opacity-75" aria-current="page">{{ $ekskul->nama_kegiatan }}</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-start">
            <!-- Gambar & Deskripsi Utama -->
            <div class="col-lg-8">
                <div class="card card-modern bg-white overflow-hidden">
                    <div style="max-height: 420px; overflow: hidden; background: #e2e8f0;">
                        @if($ekskul->gambar)
                            <img src="{{ asset($ekskul->gambar) }}" class="w-100 h-100 object-fit-cover" alt="{{ $ekskul->nama_kegiatan }}">
                        @else
                            <div class="py-5 text-center text-muted">
                                <i class="bi bi-image display-1"></i>
                            </div>
                        @endif
                    </div>
                    <div class="p-4 p-md-5">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                            <span class="badge-soft-indigo">ID Kegiatan: #{{ $ekskul->id_kegiatan }}</span>
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-3 fw-semibold">
                                <i class="bi bi-check-circle-fill me-1"></i> Aktif & Terjadwal
                            </span>
                        </div>
                        <h1 class="fw-bold mb-3">{{ $ekskul->nama_kegiatan }}</h1>
                        <h6 class="text-uppercase text-muted fw-bold small mb-2" style="letter-spacing: 0.05em;">Deskripsi Kegiatan</h6>
                        <p class="text-secondary lh-lg mb-0">
                            {{ $ekskul->deskripsi ?? 'Unit kegiatan mahasiswa yang berfokus pada pengembangan minat, bakat, dan prestasi mahasiswa secara terstruktur di bawah bimbingan dosen pembina.' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Kartu Informasi Jadwal & Pembina -->
            <div class="col-lg-4">
                <div class="card card-modern bg-white p-4 mb-4">
                    <h5 class="fw-bold mb-4">Informasi Pelaksanaan</h5>
                    
                    <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 px-3">
                            <i class="bi bi-calendar-event-fill fs-5"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Hari Rutin</small>
                            <span class="fw-bold">{{ $ekskul->hari }}</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                        <div class="bg-info bg-opacity-10 text-info rounded-3 p-2 px-3">
                            <i class="bi bi-clock-fill fs-5"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Waktu Latihan</small>
                            <span class="fw-bold">{{ $ekskul->waktu }}</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-2 px-3">
                            <i class="bi bi-person-badge-fill fs-5"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Dosen Pembina</small>
                            <span class="fw-bold">{{ $ekskul->pembina }}</span>
                        </div>
                    </div>

                    <a href="{{ route('kontak') }}" class="btn btn-primary-modern w-100 py-2 mb-2">
                        <i class="bi bi-chat-dots-fill me-1"></i> Tanya Pendaftaran UKM
                    </a>
                    <a href="{{ route('publik.ekskul') }}" class="btn btn-outline-secondary w-100 rounded-3 py-2">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Ekskul
                    </a>
                </div>
            </div>
        </div>

        <!-- Rekomendasi Kegiatan Lainnya -->
        @if($lainnya->count() > 0)
            <div class="mt-5 pt-4 border-top">
                <h4 class="fw-bold mb-4">Kegiatan Ekstrakurikuler Lainnya</h4>
                <div class="row g-4">
                    @foreach($lainnya as $other)
                        <div class="col-md-4">
                            <a href="{{ route('publik.ekskul.show', $other->id_kegiatan) }}" class="text-decoration-none text-dark d-block h-100">
                                <div class="card card-modern h-100 overflow-hidden bg-white">
                                    <div style="height: 160px; overflow: hidden; background: #e2e8f0;">
                                        @if($other->gambar)
                                            <img src="{{ asset($other->gambar) }}" class="w-100 h-100 object-fit-cover" alt="{{ $other->nama_kegiatan }}">
                                        @endif
                                    </div>
                                    <div class="card-body p-3">
                                        <span class="badge-soft-indigo small mb-2 d-inline-block">{{ $other->hari }} • {{ $other->waktu }}</span>
                                        <h6 class="fw-bold mb-1">{{ $other->nama_kegiatan }}</h6>
                                        <small class="text-muted">{{ $other->pembina }}</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection