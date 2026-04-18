<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Dokumen - HMJ SI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex flex-col items-center justify-center p-6">
    <div class="max-w-xl w-full">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">E-Verification</h1>
            <p class="text-slate-500 mt-2">HMJ Sistem Informasi Document Registry</p>
        </div>

        @if($document)
            <!-- VALID -->
            <div class="bg-white rounded-3xl shadow-2xl shadow-emerald-100/50 border border-emerald-100 overflow-hidden transform transition-all hover:scale-[1.01]">
                <div class="bg-emerald-500 p-6 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 rounded-full mb-4">
                        <i class="fa-solid fa-check text-3xl text-white"></i>
                    </div>
                    <h2 class="text-xl font-bold text-white uppercase tracking-widest">Dokumen Terverifikasi</h2>
                    <p class="text-emerald-50 mt-1 text-sm">Dokumen ini asli dan terdaftar di database kami.</p>
                </div>

                <div class="p-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest">Jenis Dokumen</p>
                            <p class="text-slate-700 font-bold capitalize">{{ $type }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest">Kode Unik</p>
                            <p class="text-slate-700 font-mono font-bold">{{ $kode }}</p>
                        </div>
                    </div>

                    @if($type == 'surat')
                        <div>
                            <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest">Nomor Surat</p>
                            <p class="text-slate-700 font-semibold">{{ $document->nomor_surat }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest">Penerima</p>
                            <p class="text-slate-700 font-semibold">{{ $document->nama_penerima }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest">Perihal</p>
                            <p class="text-slate-700 font-semibold">{{ $document->perihal }}</p>
                        </div>
                    @else
                        <div>
                            <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest">Nama Peserta</p>
                            <p class="text-slate-700 font-bold text-lg">{{ $document->nama_peserta }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest">Kegiatan</p>
                            <p class="text-slate-700 font-semibold">{{ $document->nama_kegiatan }}</p>
                        </div>
                    @endif

                    <div class="pt-6 border-t border-slate-50">
                        <div class="flex items-center space-x-3 text-slate-400">
                            <i class="fa-solid fa-calendar-day"></i>
                            <p class="text-xs font-medium">Terverifikasi pada: {{ now()->format('d M Y, H:i') }} WIB</p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- INVALID -->
            <div class="bg-white rounded-3xl shadow-2xl shadow-rose-100/50 border border-rose-100 overflow-hidden text-center p-12">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-rose-50 rounded-full mb-6">
                    <i class="fa-solid fa-triangle-exclamation text-4xl text-rose-500"></i>
                </div>
                <h2 class="text-2xl font-black text-slate-900 uppercase tracking-tighter mb-4">Dokumen Tidak Valid</h2>
                <p class="text-slate-500 mb-8 leading-relaxed px-4">
                    Mohon maaf, kode unik <span class="font-mono font-bold text-rose-600 bg-rose-50 px-2 rounded">{{ $kode }}</span> tidak ditemukan dalam database resmi HMJ Sistem Informasi.
                </p>
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 italic text-xs text-slate-400">
                    Pastikan Anda memasukkan kode yang benar atau scan ulang QR Code yang tertera pada dokumen fisik.
                </div>
            </div>
        @endif

        <footer class="mt-12 text-center text-slate-400 text-xs">
            <p>&copy; {{ date('Y') }} HMJ Sistem Informasi - Universitas Terkait</p>
        </footer>
    </div>
</body>
</html>
