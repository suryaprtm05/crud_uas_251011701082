@extends('layouts.app')

@section('title', 'Tentang Kami — EkskulHub')

@section('content')
<section class="py-5 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #312e81 100%);">
    <div class="container py-3">
        <span class="badge bg-info bg-opacity-25 text-info rounded-pill px-3 py-2 mb-2">TENTANG PLATFORM</span>
        <h1 class="fw-bold mb-2">Tentang EkskulHub</h1>
        <p class="text-light text-opacity-75 mb-0">
            Sistem informasi manajemen kegiatan ekstrakurikuler berbasis web modern.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container py-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="p-4 p-md-5 rounded-4 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #312e81 100%);">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <span class="bg-primary text-white rounded-3 px-3 py-2 fs-4"><i class="bi bi-lightning-charge-fill"></i></span>
                        <div>
                            <h4 class="fw-bold mb-0">Ekskul<span class="text-info">Hub</span></h4>
                            <small class="text-light text-opacity-75">Sistem Informasi Kegiatan Mahasiswa</small>
                        </div>
                    </div>
                    <p class="text-light text-opacity-75 mb-4">
                        Platform digital terpusat untuk memudahkan mahasiswa memperoleh informasi jadwal unit kegiatan serta membantu pengelola melakukan pendataan ekstrakurikuler secara cepat, akurat, dan terstruktur.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-white bg-opacity-10 text-light px-3 py-2">Laravel 12</span>
                        <span class="badge bg-white bg-opacity-10 text-light px-3 py-2">Bootstrap 5</span>
                        <span class="badge bg-white bg-opacity-10 text-light px-3 py-2">MySQL</span>
                        <span class="badge bg-white bg-opacity-10 text-light px-3 py-2">DataTables</span>
                        <span class="badge bg-white bg-opacity-10 text-light px-3 py-2">DomPDF</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="badge-soft-indigo small mb-2 d-inline-block">LATAR BELAKANG</span>
                <h2 class="fw-bold mb-3">Transparansi Informasi & Kemudahan Pengelolaan Data</h2>
                <p class="text-muted mb-4">
                    Dikembangkan oleh <strong>Ahmad Surya Pratama (NIM: 251011701082)</strong> sebagai bagian dari proyek mata kuliah <strong>Rekayasa Web — Program Studi Sistem Informasi S-1 Universitas Pamulang</strong>.
                </p>
                <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill text-primary mt-1"></i>
                        <span>Akses informasi jadwal ekstrakurikuler secara real-time oleh mahasiswa tanpa perlu login.</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill text-primary mt-1"></i>
                        <span>Manajemen data terpusat (CRUD lengkap) dengan validasi ketat khusus untuk admin/pengelola.</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill text-primary mt-1"></i>
                        <span>Cetak laporan rekapitulasi kegiatan dalam format PDF siap arsip.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection