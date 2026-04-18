@extends('layouts.app')

@section('title', 'Detail Sertifikat')
@section('header_title', 'Detail Sertifikat')
@section('header_subtitle', 'Informasi lengkap mengenai sertifikat.')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-8">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                <h3 class="font-bold text-slate-800 text-lg">Informasi Sertifikat</h3>
                <div class="flex space-x-2">
                    <a href="{{ route('sertifikat.edit', $sertifikat) }}" class="px-4 py-2 bg-amber-50 text-amber-600 rounded-lg text-sm font-semibold hover:bg-amber-100 transition-all flex items-center space-x-2">
                        <i class="fa-solid fa-pen-to-square"></i>
                        <span>Edit</span>
                    </a>
                </div>
            </div>

            <div class="p-8 space-y-6">
                <div>
                    <p class="text-xs text-slate-400 uppercase font-bold tracking-wider">Nama Peserta</p>
                    <p class="text-slate-700 font-bold text-xl">{{ $sertifikat->nama_peserta }}</p>
                </div>

                <div>
                    <p class="text-xs text-slate-400 uppercase font-bold tracking-wider">Nama Kegiatan</p>
                    <p class="text-slate-700 font-medium">{{ $sertifikat->nama_kegiatan }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-slate-400 uppercase font-bold tracking-wider">Jenis Kegiatan</p>
                        <p class="text-slate-700 font-medium capitalize">{{ $sertifikat->jenis_kegiatan }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase font-bold tracking-wider">Tanggal Kegiatan</p>
                        <p class="text-slate-700 font-medium">{{ \Carbon\Carbon::parse($sertifikat->tanggal_kegiatan)->format('d F Y') }}</p>
                    </div>
                </div>

                <div>
                    <p class="text-xs text-slate-400 uppercase font-bold tracking-wider">Penyelenggara</p>
                    <p class="text-slate-700 font-medium">{{ $sertifikat->penyelenggara }}</p>
                </div>

                <div>
                    <p class="text-xs text-slate-400 uppercase font-bold tracking-wider">Penandatangan</p>
                    <p class="text-slate-700 font-medium">{{ $sertifikat->penandatangan }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- QR Code Section -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 text-center sticky top-8">
            <h4 class="text-slate-800 font-bold mb-6 italic tracking-tight uppercase text-sm border-b pb-4">Verifikasi QR Code</h4>
            
            <div class="mb-6 flex justify-center p-4 bg-slate-50 rounded-2xl border border-slate-100 border-dashed">
                {!! QrCode::size(200)->generate(url('/verifikasi/' . $sertifikat->kode_unik)) !!}
            </div>

            <p class="text-slate-500 text-xs mb-8 italic">
                Scan QR Code di atas untuk memverifikasi keabsahan sertifikat ini.
            </p>

            <div class="space-y-3">
                <a href="{{ route('sertifikat.pdf', $sertifikat) }}" class="w-full py-3 bg-purple-600 text-white font-semibold rounded-xl transition-all shadow-lg shadow-purple-100 flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-file-pdf"></i>
                    <span>Unduh PDF</span>
                </a>
                <p class="text-[10px] text-slate-300 uppercase font-bold tracking-widest pt-2">Kode Unik: {{ $sertifikat->kode_unik }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
