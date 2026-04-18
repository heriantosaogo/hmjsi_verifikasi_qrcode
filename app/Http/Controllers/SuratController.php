<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use Illuminate\Http\Request;

class SuratController extends Controller
{
    public function index()
    {
        $surats = Surat::latest()->paginate(10);
        return view('surat.index', compact('surats'));
    }

    public function create()
    {
        return view('surat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_surat' => 'required|string',
            'jenis_surat' => 'required|in:undangan,pengantar,tugas,keterangan,permohonan',
            'nama_penerima' => 'required|string',
            'perihal' => 'required|string',
            'isi_surat' => 'required|string',
            'tanggal' => 'required|date',
            'penandatangan' => 'required|string',
        ]);

        Surat::create($validated);

        return redirect()->route('surat.index')->with('success', 'Surat berhasil dibuat.');
    }

    public function show(Surat $surat)
    {
        return view('surat.show', compact('surat'));
    }

    public function edit(Surat $surat)
    {
        return view('surat.edit', compact('surat'));
    }

    public function update(Request $request, Surat $surat)
    {
        $validated = $request->validate([
            'nomor_surat' => 'required|string',
            'jenis_surat' => 'required|in:undangan,pengantar,tugas,keterangan,permohonan',
            'nama_penerima' => 'required|string',
            'perihal' => 'required|string',
            'isi_surat' => 'required|string',
            'tanggal' => 'required|date',
            'penandatangan' => 'required|string',
        ]);

        $surat->update($validated);

        return redirect()->route('surat.index')->with('success', 'Surat berhasil diperbarui.');
    }

    public function destroy(Surat $surat)
    {
        $surat->delete();
        return redirect()->route('surat.index')->with('success', 'Surat berhasil dihapus.');
    }
}
