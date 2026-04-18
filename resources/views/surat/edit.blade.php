@extends('layouts.app')

@section('title', 'Edit Surat')
@section('header_title', 'Edit Surat')
@section('header_subtitle', 'Perbarui data surat di bawah ini.')

@section('content')
<div class="max-w-4xl bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-50">
        <h3 class="font-bold text-slate-800 text-lg">Form Edit Surat</h3>
    </div>

    <form action="{{ route('surat.update', $surat) }}" method="POST" class="p-8 space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label for="nomor_surat" class="block text-sm font-semibold text-slate-700">Nomor Surat</label>
                <input type="text" name="nomor_surat" id="nomor_surat" required value="{{ old('nomor_surat', $surat->nomor_surat) }}"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                    placeholder="Contoh: 001/HMJSI/III/2026">
                @error('nomor_surat') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-2">
                <label for="jenis_surat" class="block text-sm font-semibold text-slate-700">Jenis Surat</label>
                <select name="jenis_surat" id="jenis_surat" required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none appearance-none bg-white">
                    <option value="undangan" @selected(old('jenis_surat', $surat->jenis_surat) == 'undangan')>Surat Undangan</option>
                    <option value="pengantar" @selected(old('jenis_surat', $surat->jenis_surat) == 'pengantar')>Surat Pengantar</option>
                    <option value="tugas" @selected(old('jenis_surat', $surat->jenis_surat) == 'tugas')>Surat Tugas</option>
                    <option value="keterangan" @selected(old('jenis_surat', $surat->jenis_surat) == 'keterangan')>Surat Keterangan</option>
                    <option value="permohonan" @selected(old('jenis_surat', $surat->jenis_surat) == 'permohonan')>Surat Permohonan</option>
                </select>
            </div>
        </div>

        <div class="space-y-2">
            <label for="nama_penerima" class="block text-sm font-semibold text-slate-700">Nama Penerima</label>
            <input type="text" name="nama_penerima" id="nama_penerima" required value="{{ old('nama_penerima', $surat->nama_penerima) }}"
                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                placeholder="Nama lengkap penerima atau instansi">
        </div>

        <div class="space-y-2">
            <label for="perihal" class="block text-sm font-semibold text-slate-700">Perihal</label>
            <input type="text" name="perihal" id="perihal" required value="{{ old('perihal', $surat->perihal) }}"
                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                placeholder="Inti dari surat yang dibuat">
        </div>

        <div class="space-y-2">
            <label for="isi_surat" class="block text-sm font-semibold text-slate-700">Isi Surat</label>
            <textarea name="isi_surat" id="isi_surat" rows="5" required
                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                placeholder="Tuliskan isi lengkap surat di sini...">{{ old('isi_surat', $surat->isi_surat) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label for="tanggal" class="block text-sm font-semibold text-slate-700">Tanggal Surat</label>
                <input type="date" name="tanggal" id="tanggal" required value="{{ old('tanggal', $surat->tanggal) }}"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none">
            </div>

            <div class="space-y-2">
                <label for="penandatangan" class="block text-sm font-semibold text-slate-700">Penandatangan</label>
                <input type="text" name="penandatangan" id="penandatangan" required value="{{ old('penandatangan', $surat->penandatangan) }}"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none"
                    placeholder="Nama lengkap penandatangan">
            </div>
        </div>

        <div class="pt-6 flex justify-end space-x-4">
            <a href="{{ route('surat.show', $surat) }}" class="px-6 py-3 border border-slate-200 text-slate-600 font-semibold rounded-xl hover:bg-slate-50 transition-all">Batal</a>
            <button type="submit" class="px-8 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 active:scale-[0.98]">
                Perbarui Surat
            </button>
        </div>
    </form>
</div>
@endsection
