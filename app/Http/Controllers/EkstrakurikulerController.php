<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use App\Models\Profil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class EkstrakurikulerController extends Controller
{
   // 1. Halaman Beranda
public function landing()
{
    $ekskuls = Ekstrakurikuler::orderBy('id_kegiatan', 'asc')->take(3)->get();
    $totalEkskul = Ekstrakurikuler::count();
    return view('landing', compact('ekskuls', 'totalEkskul'));
}

// 2. Halaman Profil
public function profil()
{
    $profil = Profil::first();
    return view('pages.profil', compact('profil'));
}

// 3. Halaman Daftar Ekskul (Maksimal 6 item per slide/halaman)
public function daftarEkskul(Request $request)
{
    $query = Ekstrakurikuler::orderBy('id_kegiatan', 'asc');

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('nama_kegiatan', 'like', "%{$search}%")
              ->orWhere('pembina', 'like', "%{$search}%")
              ->orWhere('hari', 'like', "%{$search}%");
        });
    }

    if ($request->filled('hari')) {
        $query->where('hari', $request->hari);
    }

    $ekskuls = $query->paginate(6)->withQueryString();
    return view('pages.ekskul', compact('ekskuls'));
}

// 3b. Halaman Detail Ekskul (Publik)
public function detailEkskul($id)
{
    $ekskul = Ekstrakurikuler::findOrFail($id);
    $lainnya = Ekstrakurikuler::where('id_kegiatan', '!=', $id)
                              ->orderBy('id_kegiatan', 'asc')
                              ->take(3)
                              ->get();

    return view('pages.ekskul_detail', compact('ekskul', 'lainnya'));
}

// 4. Halaman Tentang Kami
public function tentang()
{
    return view('pages.tentang');
}

// 5. Halaman Kontak
public function kontak()
{
    $ekskuls = Ekstrakurikuler::orderBy('id_kegiatan', 'asc')->get();
    return view('pages.kontak', compact('ekskuls'));
}

// Halaman Admin - Daftar Data
public function index()
{
    $ekskuls = Ekstrakurikuler::orderBy('id_kegiatan', 'asc')->get();
    return view('admin.ekskul.index', compact('ekskuls'));
}

    public function create()
    {
        return view('admin.ekskul.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:150',
            'hari'          => 'required|string|max:50',
            'waktu'         => 'required|string|max:50',
            'pembina'       => 'required|string|max:100',
            'deskripsi'     => 'nullable|string',
            'gambar'        => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'nama_kegiatan.required' => 'Nama kegiatan wajib diisi.',
            'hari.required'          => 'Hari pelaksanaan wajib dipilih.',
            'waktu.required'         => 'Waktu pelaksanaan wajib diisi.',
            'pembina.required'       => 'Nama pembina wajib diisi.',
            'gambar.required'        => 'Gambar kegiatan wajib diunggah.',
            'gambar.image'           => 'File harus berupa gambar.',
            'gambar.max'             => 'Ukuran gambar maksimal 2MB.',
        ]);

        if ($request->hasFile('gambar')) {
    $file = $request->file('gambar');
    $namaFile = time() . '_' . $file->getClientOriginalName();
    $file->move(public_path('images/ekskul'), $namaFile);
    $validated['gambar'] = 'images/ekskul/' . $namaFile;
}

        Ekstrakurikuler::create($validated);

        return redirect()->route('ekskul.index')->with('success', 'Data kegiatan ekstrakurikuler berhasil ditambahkan!');
    }

    public function show($id)
    {
        $ekskul = Ekstrakurikuler::findOrFail($id);
        return view('admin.ekskul.show', compact('ekskul'));
    }

    public function edit($id)
    {
        $ekskul = Ekstrakurikuler::findOrFail($id);
        return view('admin.ekskul.edit', compact('ekskul'));
    }

    public function update(Request $request, $id)
    {
        $ekskul = Ekstrakurikuler::findOrFail($id);

        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:150',
            'hari'          => 'required|string|max:50',
            'waktu'         => 'required|string|max:50',
            'pembina'       => 'required|string|max:100',
            'deskripsi'     => 'nullable|string',
            'gambar'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
    if ($ekskul->gambar && file_exists(public_path($ekskul->gambar))) {
        unlink(public_path($ekskul->gambar));
    }
    $file = $request->file('gambar');
    $namaFile = time() . '_' . $file->getClientOriginalName();
    $file->move(public_path('images/ekskul'), $namaFile);
    $validated['gambar'] = 'images/ekskul/' . $namaFile;
}

        $ekskul->update($validated);

        return redirect()->route('ekskul.index')->with('success', 'Data kegiatan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $ekskul = Ekstrakurikuler::findOrFail($id);

        if ($ekskul->gambar && file_exists(public_path($ekskul->gambar))) {
    unlink(public_path($ekskul->gambar));
}

        $ekskul->delete();

        return redirect()->route('ekskul.index')->with('success', 'Data kegiatan berhasil dihapus!');
    }

    // Export Laporan PDF (Preview di Browser sebelum Download)
public function exportPdf()
{
    $ekskuls = Ekstrakurikuler::orderBy('id_kegiatan', 'asc')->get();
    $pdf = Pdf::loadView('admin.ekskul.pdf', compact('ekskuls'))
              ->setPaper('a4', 'landscape');

    return $pdf->stream('Laporan_Kegiatan_Ekstrakurikuler_251011701082.pdf');
}
}