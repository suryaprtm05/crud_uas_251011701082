@extends('layouts.app')

@section('title', 'Edit Visi & Misi — Dashboard Admin')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-1">Edit Visi & Misi</h3>
                    <p class="text-muted small mb-0">Perubahan akan langsung ditampilkan di halaman publik <strong>Profil</strong>.</p>
                </div>
                <a href="{{ route('profil') }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-3">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman Profil
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card card-modern bg-white p-4">
                <form action="{{ route('admin.profil.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul / Tagline Visi <span class="text-danger">*</span></label>
                        <input type="text" name="judul_visi" class="form-control @error('judul_visi') is-invalid @enderror" value="{{ old('judul_visi', $profil->judul_visi) }}">
                        @error('judul_visi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi Visi <span class="text-danger">*</span></label>
                        <textarea name="visi" rows="4" class="form-control @error('visi') is-invalid @enderror">{{ old('visi', $profil->visi) }}</textarea>
                        @error('visi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Poin-Poin Misi <span class="text-danger">*</span></label>
                        <textarea name="misi" rows="5" class="form-control @error('misi') is-invalid @enderror" placeholder="Tuliskan setiap poin misi pada baris baru (tekan Enter)...">{{ old('misi', $profil->misi) }}</textarea>
                        <div class="form-text">Tips: Pisahkan setiap poin misi dengan menekan <strong>Enter</strong> (baris baru) agar otomatis tampil sebagai daftar poin di halaman Profil.</div>
                        @error('misi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary-modern w-100 py-2">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan Visi & Misi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection