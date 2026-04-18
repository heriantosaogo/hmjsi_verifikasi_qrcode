@extends('layouts.app')

@section('title', 'Dashboard')
@section('header_title', 'Dashboard Overview')
@section('header_subtitle', 'Selamat Datang, Admin HMJ SI')

@section('content')
<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <div class="flex items-center space-x-4">
            <div class="p-3 bg-blue-100 text-blue-600 rounded-xl">
                <i class="fa-solid fa-envelope text-xl"></i>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Total Surat</p>
                <h4 class="text-2xl font-bold text-slate-800">{{ \App\Models\Surat::count() }}</h4>
            </div>
        </div>
    </div>
    
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <div class="flex items-center space-x-4">
            <div class="p-3 bg-purple-100 text-purple-600 rounded-xl">
                <i class="fa-solid fa-certificate text-xl"></i>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Total Sertifikat</p>
                <h4 class="text-2xl font-bold text-slate-800">{{ \App\Models\Sertifikat::count() }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-50 flex justify-between items-center">
        <h3 class="font-bold text-slate-800">Dokumen Terbaru</h3>
        <a href="{{ route('surat.index') }}" class="text-blue-600 text-sm font-medium hover:underline">Lihat Semua</a>
    </div>
    <div class="p-8 text-center text-slate-400 italic">
        @if(\App\Models\Surat::count() == 0 && \App\Models\Sertifikat::count() == 0)
            Belum ada dokumen yang dibuat.
        @else
            Dokumen tersedia di menu masing-masing.
        @endif
    </div>
</div>
@endsection
