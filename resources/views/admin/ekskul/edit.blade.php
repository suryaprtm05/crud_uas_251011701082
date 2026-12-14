@extends('layouts.app')

@section('title', 'Edit Kegiatan Ekstrakurikuler')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card card-modern bg-white p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">Edit Kegiatan #{{ $ekskul->id_kegiatan }}</h4>
                    <a href="{{ route('ekskul.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <form action="{{ route('ekskul.update', $ekskul->id_kegiatan) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kegiatan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kegiatan" class="form-control @error('nama_kegiatan') is-invalid @enderror" value="{{ old('nama_kegiatan', $ekskul->nama_kegiatan) }}">
                        @error('nama_kegiatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Hari <span class="text-danger">*</span></label>
                            <select name="hari" class="form-select @error('hari') is-invalid @enderror">
                                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                                    <option value="{{ $hari }}" {{ old('hari', $ekskul->hari) == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                                @endforeach
                            </select>
                            @error('hari') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Waktu <span class="text-danger">*</span></label>
                            <input type="text" name="waktu" class="form-control @error('waktu') is-invalid @enderror" value="{{ old('waktu', $ekskul->waktu) }}">
                            @error('waktu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Pembina <span class="text-danger">*</span></label>
                        <input type="text" name="pembina" class="form-control @error('pembina') is-invalid @enderror" value="{{ old('pembina', $ekskul->pembina) }}">
                        @error('pembina') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ganti Gambar (Kosongkan jika tidak diubah)</label>
                        @if($ekskul->gambar)
                            <div class="mb-2">
                                <img src="{{ asset($ekskul->gambar) }}" class="rounded-3 border" width="140">
                            </div>
                        @endif
                        <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Deskripsi Singkat</label>
                        <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $ekskul->deskripsi) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary-modern w-100 py-2">
                        <i class="bi bi-check2-circle me-1"></i> Perbarui Data
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection