<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use Illuminate\Http\Request;

class UmkmController extends Controller
{
    /** Halaman resume publik — Asiyah Poultry (dibaca semua pengunjung). */
    public function tentang()
    {
        $umkm = Umkm::where('slug', Umkm::ASIYAH_SLUG)->firstOrFail();

        return view('umkm.tentang', compact('umkm'));
    }

    /** Form edit konten resume — hanya admin (rute + middleware). */
    public function editResume()
    {
        $umkm = Umkm::where('slug', Umkm::ASIYAH_SLUG)->firstOrFail();

        return view('umkm.admin-edit', compact('umkm'));
    }

    public function updateResume(Request $request)
    {
        $umkm = Umkm::where('slug', Umkm::ASIYAH_SLUG)->firstOrFail();

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:500',
            'deskripsi' => 'required|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'layanan' => 'nullable|string',
            'pencapaian' => 'nullable|string',
            'alamat' => 'required|string|max:500',
            'no_hp' => 'required|string|max:30',
        ]);

        $umkm->update($validated);

        return redirect()
            ->route('admin.umkm.edit')
            ->with('success', 'Halaman Tentang UMKM berhasil diperbarui.');
    }
}
