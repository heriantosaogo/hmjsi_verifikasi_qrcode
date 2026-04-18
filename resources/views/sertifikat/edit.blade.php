@extends('layouts.app')

@section('title', 'Edit Sertifikat')
@section('header_title', 'Edit Sertifikat')
@section('header_subtitle', 'Perbarui data sertifikat di bawah ini.')

@section('content')
<div class="max-w-4xl bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-50">
        <h3 class="font-bold text-slate-800 text-lg">Form Edit Sertifikat</h3>
    </div>

    <form action="{{ route('sertifikat.update', $sertifikat) }}" method="POST" class="p-8 space-y-6">
        @csrf
        @method('PUT')
        
        <div class="space-y-2">
            <label for="nama_peserta" class="block text-sm font-semibold text-slate-700">Nama Peserta</label>
            <input type="text" name="nama_peserta" id="nama_peserta" required value="{{ old('nama_peserta', $sertifikat->nama_peserta) }}"
                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all outline-none"
                placeholder="Nama lengkap peserta">
            @error('nama_peserta') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>

        <div class="space-y-2">
            <label for="nama_kegiatan" class="block text-sm font-semibold text-slate-700">Nama Kegiatan</label>
            <input type="text" name="nama_kegiatan" id="nama_kegiatan" required value="{{ old('nama_kegiatan', $sertifikat->nama_kegiatan) }}"
                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all outline-none"
                placeholder="Contoh: Seminar Nasional Teknologi Informasi 2026">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label for="jenis_kegiatan" class="block text-sm font-semibold text-slate-700">Jenis Kegiatan</label>
                <select name="jenis_kegiatan" id="jenis_kegiatan" required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all outline-none appearance-none bg-white">
                    <option value="seminar" @selected(old('jenis_kegiatan', $sertifikat->jenis_kegiatan) == 'seminar')>Seminar</option>
                    <option value="workshop" @selected(old('jenis_kegiatan', $sertifikat->jenis_kegiatan) == 'workshop')>Workshop</option>
                    <option value="pelatihan" @selected(old('jenis_kegiatan', $sertifikat->jenis_kegiatan) == 'pelatihan')>Pelatihan</option>
                    <option value="kepanitiaan" @selected(old('jenis_kegiatan', $sertifikat->jenis_kegiatan) == 'kepanitiaan')>Kepanitiaan</option>
                    <option value="lomba" @selected(old('jenis_kegiatan', $sertifikat->jenis_kegiatan) == 'lomba')>Lomba</option>
                </select>
            </div>

            <div class="space-y-2">
                <label for="tanggal_kegiatan" class="block text-sm font-semibold text-slate-700">Tanggal Kegiatan</label>
                <input type="date" name="tanggal_kegiatan" id="tanggal_kegiatan" required value="{{ old('tanggal_kegiatan', $sertifikat->tanggal_kegiatan) }}"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all outline-none">
            </div>
        </div>

        <div class="space-y-2">
            <label for="penyelenggara" class="block text-sm font-semibold text-slate-700">Penyelenggara</label>
            <input type="text" name="penyelenggara" id="penyelenggara" required value="{{ old('penyelenggara', $sertifikat->penyelenggara) }}"
                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all outline-none"
                placeholder="Pihak yang menyelenggarakan kegiatan">
        </div>

        <div class="space-y-2">
            <label for="penandatangan" class="block text-sm font-semibold text-slate-700">Penandatangan</label>
            <input type="text" name="penandatangan" id="penandatangan" required value="{{ old('penandatangan', $sertifikat->penandatangan) }}"
                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all outline-none"
                placeholder="Nama lengkap penandatangan sertifikat">
        </div>

        <div class="pt-6 flex justify-end space-x-4">
            <a href="{{ route('sertifikat.show', $sertifikat) }}" class="px-6 py-3 border border-slate-200 text-slate-600 font-semibold rounded-xl hover:bg-slate-50 transition-all">Batal</a>
            <button type="submit" class="px-8 py-3 bg-purple-600 text-white font-semibold rounded-xl hover:bg-purple-700 transition-all shadow-lg shadow-purple-200 active:scale-[0.98]">
                Perbarui Sertifikat
            </button>
        </div>
    </form>
</div>
@endsection
