<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\Sertifikat;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    public function show($kode)
    {
        $document = Surat::where('kode_unik', $kode)->first();
        $type = 'surat';

        if (!$document) {
            $document = Sertifikat::where('kode_unik', $kode)->first();
            $type = 'sertifikat';
        }

        return view('verifikasi.show', [
            'document' => $document,
            'type' => $type,
            'kode' => $kode
        ]);
    }
}
