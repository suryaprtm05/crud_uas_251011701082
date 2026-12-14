@extends('layouts.app')

@section('title', 'Profil Kemahasiswaan — EkskulHub')

@section('content')
<section class="py-5 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #312e81 100%);">
    <div class="container py-3">
        <span class="badge bg-info bg-opacity-25 text-info rounded-pill px-3 py-2 mb-2">PROFIL KEMAHASISWAAN</span>
        <h1 class="fw-bold mb-2">Unit Kegiatan Mahasiswa & Ekstrakurikuler</h1>
        <p class="text-light text-opacity-75 mb-0" style="max-width: 650px;">
            Mengenal visi, misi, serta peran pembinaan bakat dan minat mahasiswa di lingkungan kampus.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container py-2">
        <div class="row g-4 mb-5">
    <div class="col-md-6">
        <div class="card card-modern h-100 p-4 bg-white">
            <span class="badge-soft-indigo small mb-3 d-inline-block" style="width: fit-content;">VISI KAMI</span>
            <h4 class="fw-bold mb-3">{{ $profil->judul_visi ?? 'Mencetak Generasi Unggul, Kreatif & Berdaya Saing' }}</h4>
            <p class="text-muted mb-0">
                {{ $profil->visi ?? 'Menjadi pusat pengembangan potensi non-akademik mahasiswa yang berintegritas dan inovatif.' }}
            </p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-modern h-100 p-4 bg-white">
            <span class="badge-soft-indigo small mb-3 d-inline-block" style="width: fit-content;">MISI KAMI</span>
            <ul class="text-muted mb-0 d-flex flex-column gap-2">
                @if(!empty($profil->misi))
                    @foreach(explode("\n", trim($profil->misi)) as $poinMisi)
                        @if(trim($poinMisi) !== '')
                            <li>{{ trim($poinMisi) }}</li>
                        @endif
                    @endforeach
                @else
                    <li>Menyediakan wadah pembinaan bakat olahraga, seni, riset teknologi, dan kewirausahaan.</li>
                @endif
            </ul>
        </div>
    </div>
</div>

        <h3 class="fw-bold text-center mb-4">Pilar Pembinaan Ekstrakurikuler</h3>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-modern h-100 p-4 bg-white">
                    <div class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-trophy-fill fs-5"></i>
                    </div>
                    <h5 class="fw-bold">Pembinaan Terstruktur</h5>
                    <p class="text-muted small mb-0">
                        Setiap kegiatan didampingi langsung oleh dosen pembina dan pelatih berpengalaman sesuai bidang keahlian masing-masing.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-modern h-100 p-4 bg-white">
                    <div class="bg-info text-dark rounded-3 d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-calendar2-check-fill fs-5"></i>
                    </div>
                    <h5 class="fw-bold">Jadwal Terintegrasi</h5>
                    <p class="text-muted small mb-0">
                        Pelaksanaan latihan dan pertemuan rutin dirancang fleksibel agar tetap selaras dengan jadwal perkuliahan reguler.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-modern h-100 p-4 bg-white">
                    <div class="bg-warning text-dark rounded-3 d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-people-fill fs-5"></i>
                    </div>
                    <h5 class="fw-bold">Jejaring & Komunitas</h5>
                    <p class="text-muted small mb-0">
                        Memperluas relasi lintas program studi dan fakultas melalui proyek kolaborasi, kompetisi, dan pengabdian masyarakat.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection