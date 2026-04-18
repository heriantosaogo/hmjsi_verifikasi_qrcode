<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat - {{ $surat->kode_unik }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; line-height: 1.6; color: #333; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; font-size: 14px; }
        .content { margin-bottom: 50px; }
        .content .meta { margin-bottom: 20px; }
        .content .meta p { margin: 2px 0; font-size: 13px; }
        .content .body { text-align: justify; margin-bottom: 30px; }
        .footer { position: relative; }
        .signature { position: absolute; right: 0; text-align: center; width: 250px; }
        .signature p { margin: 0; }
        .signature .name { margin-top: 80px; font-weight: bold; text-decoration: underline; }
        .qrcode-container { margin-top: 50px; }
        .qrcode-container p { font-size: 10px; color: #666; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Himpunan Mahasiswa Sistem Informasi</h1>
        <p>Universitas Sistem Informasi Jaya</p>
        <p>Sekretariat: Gedung Ormawa Lt. 2, Jalan Raya Utama No. 123</p>
    </div>

    <div class="content">
        <div class="meta">
            <p>Nomor : {{ $surat->nomor_surat }}</p>
            <p>Lampiran : -</p>
            <p>Perihal : {{ $surat->perihal }}</p>
            <p style="text-align: right;">{{ \Carbon\Carbon::parse($surat->tanggal)->format('d F Y') }}</p>
        </div>

        <div style="margin-top: 30px;">
            <p>Yth. {{ $surat->nama_penerima }}</p>
            <p>Di tempat</p>
        </div>

        <div class="body">
            <p>Dengan hormat,</p>
            <p>{{ $surat->isi_surat }}</p>
            <p>Demikian surat ini kami sampaikan. Atas perhatian dan kerjasamanya kami ucapkan terima kasih.</p>
        </div>
    </div>

    <div class="footer">
        <div class="signature">
            <p>Hormat Kami,</p>
            <p>Pengurus HMJ SI</p>
            <p class="name">{{ $surat->penandatangan }}</p>
        </div>

        <div class="qrcode-container">
            <img src="data:image/png;base64,{{ $qrcode }}" alt="QR Code" width="80">
            <p>Dokumen ini sah secara digital.<br>Scan untuk verifikasi keaslian.</p>
            <p style="font-family: monospace; font-weight: bold;">KODE: {{ $surat->kode_unik }}</p>
        </div>
    </div>
</body>
</html>
