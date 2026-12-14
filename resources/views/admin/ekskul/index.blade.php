@extends('layouts.app')

@section('title', 'Kelola Kegiatan Ekstrakurikuler')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1">Data Kegiatan Ekstrakurikuler</h3>
            <p class="text-muted small mb-0">Kelola master data kegiatan, jadwal, pembina, dan cetak laporan PDF.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ekskul.pdf') }}" target="_blank" class="btn btn-danger rounded-3 px-3 fw-semibold">
    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
</a>
            <a href="{{ route('ekskul.create') }}" class="btn btn-primary-modern">
                <i class="bi bi-plus-lg me-1"></i> Tambah Kegiatan
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card card-modern bg-white p-4">
        <div class="table-responsive">
            <table id="tabelEkskul" class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Nama Kegiatan</th>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Pembina</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ekskuls as $row)
                        <tr>
                            <td class="fw-bold text-primary">#{{ $row->id_kegiatan }}</td>
                            <td>
                                @if($row->gambar)
                                    <img src="{{ asset($row->gambar) }}" alt="Gambar" class="rounded-3 object-fit-cover" width="64" height="48">
                                @else
                                    <span class="badge bg-secondary">No Image</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $row->nama_kegiatan }}</td>
                            <td><span class="badge-soft-indigo">{{ $row->hari }}</span></td>
                            <td>{{ $row->waktu }}</td>
                            <td>{{ $row->pembina }}</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('ekskul.show', $row->id_kegiatan) }}" class="btn btn-outline-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('ekskul.edit', $row->id_kegiatan) }}" class="btn btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('ekskul.destroy', $row->id_kegiatan) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kegiatan {{ $row->nama_kegiatan }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#tabelEkskul').DataTable({
            order: [],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
            }
        });
    });
</script>
@endpush