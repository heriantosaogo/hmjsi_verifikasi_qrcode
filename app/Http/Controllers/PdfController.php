<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\Sertifikat;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PdfController extends Controller
{
    public function surat(Surat $surat)
    {
        $qrcode = base64_encode(QrCode::format('png')->size(100)->generate(url('/verifikasi/' . $surat->kode_unik)));

        $pdf = Pdf::loadView('pdf.surat', compact('surat', 'qrcode'));
        return $pdf->download('Surat_' . $surat->kode_unik . '.pdf');
    }

    public function sertifikat(Sertifikat $sertifikat)
    {
        $qrcode = base64_encode(QrCode::format('png')->size(100)->generate(url('/verifikasi/' . $sertifikat->kode_unik)));

        $pdf = Pdf::loadView('pdf.sertifikat', compact('sertifikat', 'qrcode'));
        return $pdf->download('Sertifikat_' . $sertifikat->kode_unik . '.pdf');
    }
}
