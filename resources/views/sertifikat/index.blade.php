@extends('layouts.app')

@section('title', 'Manajemen Sertifikat')
@section('header_title', 'Daftar Sertifikat')
@section('header_subtitle', 'Kelola semua sertifikat kegiatan di sini.')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-50 flex justify-between items-center">
        <h3 class="font-bold text-slate-800 text-lg">Semua Sertifikat</h3>
        <a href="{{ route('sertifikat.create') }}" class="px-4 py-2 bg-purple-600 text-white rounded-lg text-sm font-semibold hover:bg-purple-700 transition-all flex items-center space-x-2">
            <i class="fa-solid fa-plus"></i>
            <span>Buat Sertifikat Baru</span>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50">
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">Kode Unik</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">Nama Peserta</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">Kegiatan</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">Jenis</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">Tanggal</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($sertifikats as $sertifikat)
                <tr class="hover:bg-slate-50/50 transition-all">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 bg-slate-100 text-slate-700 rounded-full text-xs font-bold tracking-tight border border-slate-200 uppercase">{{ $sertifikat->kode_unik }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap font-medium text-slate-700">{{ $sertifikat->nama_peserta }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-slate-600">{{ $sertifikat->nama_kegiatan }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $badgeColor = 'bg-rose-50 text-rose-600 border border-rose-100';
                            if ($sertifikat->jenis_kegiatan == 'seminar') $badgeColor = 'bg-indigo-50 text-indigo-600 border border-indigo-100';
                            if ($sertifikat->jenis_kegiatan == 'workshop') $badgeColor = 'bg-cyan-50 text-cyan-600 border border-cyan-100';
                            if ($sertifikat->jenis_kegiatan == 'pelatihan') $badgeColor = 'bg-emerald-50 text-emerald-600 border border-emerald-100';
                        @endphp
                        <span class="px-2 py-0.5 rounded-md text-[10px] uppercase font-bold tracking-wider {{ $badgeColor }}">
                            {{ $sertifikat->jenis_kegiatan }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-slate-500 text-sm italic">{{ $sertifikat->tanggal_kegiatan->format('d M Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                        <a href="{{ route('sertifikat.show', $sertifikat) }}" class="p-2 text-slate-400 hover:text-blue-600 transition-all" title="Detail">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <a href="{{ route('sertifikat.edit', $sertifikat) }}" class="p-2 text-slate-400 hover:text-amber-600 transition-all" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('sertifikat.destroy', $sertifikat) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-slate-400 hover:text-red-500 transition-all" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus sertifikat ini?')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-8 py-10 text-center text-slate-400 italic">
                        Belum ada sertifikat yang terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($sertifikats->hasPages())
    <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">
        {{ $sertifikats->links() }}
    </div>
    @endif
</div>
@endsection
