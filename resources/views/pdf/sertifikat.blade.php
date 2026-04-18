<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sertifikat - {{ $sertifikat->kode_unik }}</title>
    <style>
        @page { margin: 0; }
        body { font-family: 'Helvetica', sans-serif; margin: 0; padding: 0; background-color: #f8fafc; }
        .border-outer { border: 20px solid #1e293b; height: 100vh; padding: 20px; box-sizing: border-box; }
        .border-inner { border: 5px solid #3b82f6; height: 100%; padding: 50px; text-align: center; box-sizing: border-box; background-color: #fff; }
        .header h1 { font-size: 50px; color: #1e293b; margin: 0; text-transform: uppercase; letter-spacing: 5px; }
        .header h2 { font-size: 24px; color: #3b82f6; margin: 10px 0 30px; }
        .content p { font-size: 18px; color: #64748b; margin: 20px 0; }
        .content .name { font-size: 40px; font-weight: bold; color: #0f172a; border-bottom: 2px solid #cbd5e1; display: inline-block; padding: 0 50px 10px; margin-bottom: 30px; }
        .content .event { font-size: 22px; font-weight: bold; color: #1e293b; }
        .footer { margin-top: 60px; position: relative; }
        .signature { position: absolute; bottom: 0; right: 80px; text-align: center; width: 300px; }
        .signature .name { font-weight: bold; font-size: 18px; margin-top: 80px; text-decoration: underline; color: #0f172a; }
        .qrcode { position: absolute; bottom: 0; left: 80px; text-align: center; }
        .qrcode p { font-size: 10px; color: #94a3b8; margin-top: 5px; font-family: monospace; }
    </style>
</head>
<body>
    <div class="border-outer">
        <div class="border-inner">
            <div class="header">
                <h1>Sertifikat</h1>
                <h2>{{ strtoupper($sertifikat->jenis_kegiatan) }}</h2>
            </div>
            
            <div class="content">
                <p>Diberikan kepada:</p>
                <div class="name">{{ $sertifikat->nama_peserta }}</div>
                <p>Sebagai Peserta dalam kegiatan:</p>
                <div class="event">{{ $sertifikat->nama_kegiatan }}</div>
                <p>Yang diselenggarakan oleh {{ $sertifikat->penyelenggara }} pada tanggal {{ \Carbon\Carbon::parse($sertifikat->tanggal_kegiatan)->format('d F Y') }}.</p>
            </div>

            <div class="footer">
                <div class="qrcode">
                    <img src="data:image/png;base64,{{ $qrcode }}" alt="QR Code" width="100">
                    <p>VERIFIED: {{ $sertifikat->kode_unik }}</p>
                </div>
                
                <div class="signature">
                    <p style="color: #64748b;">Mengetahui,</p>
                    <p style="font-weight: bold; color: #1e293b;">Ketua Pelaksana</p>
                    <div class="name">{{ $sertifikat->penandatangan }}</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
