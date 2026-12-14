<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function edit()
    {
        $profil = Profil::firstOrCreate([], [
            'judul_visi' => 'Mencetak Generasi Unggul, Kreatif & Berdaya Saing',
            'visi'       => 'Menjadi pusat pengembangan potensi non-akademik mahasiswa yang berintegritas dan inovatif.',
            'misi'       => "Menyediakan wadah pembinaan bakat.\nMendorong jiwa kepemimpinan.",
        ]);

        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'judul_visi' => 'required|string|max:150',
            'visi'       => 'required|string',
            'misi'       => 'required|string',
        ], [
            'judul_visi.required' => 'Judul visi wajib diisi.',
            'visi.required'       => 'Isi visi wajib diisi.',
            'misi.required'       => 'Isi misi wajib diisi.',
        ]);

        $profil = Profil::first();
        $profil->update($validated);

        return redirect()->route('admin.profil.edit')->with('success', 'Visi & Misi berhasil diperbarui dan langsung tampil di halaman Profil!');
    }
}