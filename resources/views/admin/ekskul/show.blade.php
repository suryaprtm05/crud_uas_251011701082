@extends('layouts.app')

@section('title', 'Detail Kegiatan Ekstrakurikuler')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card card-modern bg-white overflow-hidden">
                @if($ekskul->gambar)
                    <img src="{{ asset($ekskul->gambar) }}" class="w-100 object-fit-cover" style="max-height: 300px;" alt="{{ $ekskul->nama_kegiatan }}">
                @endif
                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge-soft-indigo">ID Kegiatan: #{{ $ekskul->id_kegiatan }}</span>
                        <a href="{{ route('ekskul.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">Kembali</a>
                    </div>
                    <h3 class="fw-bold mb-3">{{ $ekskul->nama_kegiatan }}</h3>
                    <table class="table table-borderless">
                        <tr>
                            <th width="150" class="text-muted">Hari Latihan</th>
                            <td class="fw-semibold">: {{ $ekskul->hari }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Waktu</th>
                            <td class="fw-semibold">: {{ $ekskul->waktu }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Pembina</th>
                            <td class="fw-semibold">: {{ $ekskul->pembina }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Deskripsi</th>
                            <td>: {{ $ekskul->deskripsi ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection