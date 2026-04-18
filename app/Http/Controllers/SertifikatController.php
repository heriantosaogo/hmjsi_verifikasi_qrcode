<?php

namespace App\Http\Controllers;

use App\Models\Sertifikat;
use Illuminate\Http\Request;

class SertifikatController extends Controller
{
    public function index()
    {
        $sertifikats = Sertifikat::latest()->paginate(10);
        return view('sertifikat.index', compact('sertifikats'));
    }

    public function create()
    {
        return view('sertifikat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_peserta' => 'required|string',
            'nama_kegiatan' => 'required|string',
            'jenis_kegiatan' => 'required|in:seminar,workshop,pelatihan,kepanitiaan,lomba',
            'tanggal_kegiatan' => 'required|date',
            'penyelenggara' => 'required|string',
            'penandatangan' => 'required|string',
        ]);

        Sertifikat::create($validated);

        return redirect()->route('sertifikat.index')->with('success', 'Sertifikat berhasil dibuat.');
    }

    public function show(Sertifikat $sertifikat)
    {
        return view('sertifikat.show', compact('sertifikat'));
    }

    public function edit(Sertifikat $sertifikat)
    {
        return view('sertifikat.edit', compact('sertifikat'));
    }

    public function update(Request $request, Sertifikat $sertifikat)
    {
        $validated = $request->validate([
            'nama_peserta' => 'required|string',
            'nama_kegiatan' => 'required|string',
            'jenis_kegiatan' => 'required|in:seminar,workshop,pelatihan,kepanitiaan,lomba',
            'tanggal_kegiatan' => 'required|date',
            'penyelenggara' => 'required|string',
            'penandatangan' => 'required|string',
        ]);

        $sertifikat->update($validated);

        return redirect()->route('sertifikat.index')->with('success', 'Sertifikat berhasil diperbarui.');
    }

    public function destroy(Sertifikat $sertifikat)
    {
        $sertifikat->delete();
        return redirect()->route('sertifikat.index')->with('success', 'Sertifikat berhasil dihapus.');
    }
}
