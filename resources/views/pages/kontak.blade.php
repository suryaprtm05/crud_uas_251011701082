@extends('layouts.app')

@section('title', 'Kontak Sekretariat — EkskulHub')

@section('content')
<section class="py-5 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #312e81 100%);">
    <div class="container py-3">
        <span class="badge bg-info bg-opacity-25 text-info rounded-pill px-3 py-2 mb-2">HUBUNGI KAMI</span>
        <h1 class="fw-bold mb-2">Sekretariat & Pusat Informasi UKM</h1>
        <p class="text-light text-opacity-75 mb-0">
            Silakan hubungi kami untuk pertanyaan seputar pendaftaran anggota baru maupun jadwal latihan.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container py-2">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="card card-modern bg-white p-4 h-100">
                    <h4 class="fw-bold mb-3">Informasi Kontak</h4>
                    <p class="text-muted small mb-4">
                        Tim administrasi kemahasiswaan siap melayani informasi seputar kegiatan ekstrakurikuler pada jam kerja.
                    </p>
                    <div class="d-flex flex-column gap-4">
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 px-3">
                                <i class="bi bi-geo-alt-fill fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Alamat Kampus</h6>
                                <small class="text-muted">Jl. Puspitek Raya No. 10, Serpong - Tangerang Selatan, Banten</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 px-3">
                                <i class="bi bi-envelope-fill fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Email Resmi</h6>
                                <small class="text-muted">ekskulhub@sisteminformasi.unpam.ac.id</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 px-3">
                                <i class="bi bi-telephone-fill fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Telepon / Sekretariat</h6>
                                <small class="text-muted">(021) 742 7010 — Senin - Sabtu, 08:00 - 17:00 WIB</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card card-modern bg-white p-4 p-md-5 h-100">
                    <h4 class="fw-bold mb-3">Kirim Pesan Cepat</h4>
                    <div id="alertKontak" class="alert alert-success d-none rounded-3 small">
                        <i class="bi bi-check-circle-fill me-1"></i> Terima kasih! Pesan Anda telah diterima oleh tim sekretariat EkskulHub.
                    </div>
                    <form id="formKontak">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Nama Lengkap</label>
                                <input type="text" class="form-control" placeholder="Masukkan nama Anda" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">NIM / Email</label>
                                <input type="text" class="form-control" placeholder="Contoh: 251011701082" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small">UKM yang Diminati</label>
                                <select class="form-select">
                                    <option value="">-- Pilih Kegiatan (Opsional) --</option>
                                    @foreach($ekskuls as $item)
                                        <option value="{{ $item->nama_kegiatan }}">{{ $item->nama_kegiatan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Pesan / Pertanyaan</label>
                                <textarea rows="4" class="form-control" placeholder="Tuliskan pertanyaan Anda di sini..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary-modern px-4 py-2">
                                    <i class="bi bi-send-fill me-1"></i> Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#formKontak').on('submit', function(e) {
            e.preventDefault();
            $('#alertKontak').removeClass('d-none');
            this.reset();
        });
    });
</script>
@endpush