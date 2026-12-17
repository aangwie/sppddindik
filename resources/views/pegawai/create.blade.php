@extends('layouts.app')
@section('title', 'Form Pegawai Baru')
@section('header_title', 'Form Pegawai Baru')
@section('content')
<div class="max-w-lg mx-auto bg-white rounded-xl shadow-lg w-full overflow-hidden">
    <div class="bg-linear-to-r from-blue-600 to-indigo-600 px-6 py-4 border-b border-blue-700">
        <h2 class="text-white font-bold text-lg">Tambah Pegawai Baru</h2>
    </div>

    <form action="{{ route('pegawai.store') }}" method="POST" class="p-5 sm:p-6 md:p-8 space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <input type="text" name="nama_pegawai" value="{{ old('nama_pegawai') }}" required placeholder="Contoh: Ahmad Fauzi, S.Pd"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 px-4 py-2 border">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">NIP (Nomor Induk Pegawai)</label>
            <input type="number" name="nip" value="{{ old('nip') }}" placeholder="Kosongkan jika Non-ASN"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 px-4 py-2 border">
            <p class="text-xs text-gray-400 mt-1">Hanya angka. Biarkan kosong untuk Honorer.</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan</label>
            <select name="jabatan_id" required class="w-full border p-2 rounded-sm">
                <option value="" disabled selected>-- Pilih Jabatan --</option>
                @foreach($jabatans as $jabatan)
                <option value="{{ $jabatan->id }}">{{ $jabatan->nama_jabatan }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Pangkat</label>
            <select name="pangkat_id" required class="w-full border border-gray-300 p-2 rounded-lg bg-white">
                <option value="" disabled {{ old('pangkat_id') ? '' : 'selected' }}>-- Pilih Pangkat --</option>
                @foreach($pangkats as $pangkat)
                    <option value="{{ $pangkat->id }}" {{ old('pangkat_id') == $pangkat->id ? 'selected' : '' }}>{{ $pangkat->nama_pangkat }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Golongan</label>
            <select name="golongan_id" required class="w-full border border-gray-300 p-2 rounded-lg bg-white">
                <option value="" disabled {{ old('golongan_id') ? '' : 'selected' }}>-- Pilih Golongan --</option>
                @foreach($golongans as $golongan)
                    <option value="{{ $golongan->id }}" {{ old('golongan_id') == $golongan->id ? 'selected' : '' }}>{{ $golongan->nama_golongan }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan dalam Kepegawaian</label>
            <input type="text" name="jabatan_kepegawaian" value="{{ old('jabatan_kepegawaian') }}"
                placeholder="Contoh: Sekretaris, Kepala Bidang PAUD, Kepala Bidang SD"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 px-4 py-2 border">
            <p class="text-xs text-gray-400 mt-1">Dapat diisi manual oleh admin, misalnya: Sekretaris, Kepala Bidang PAUD, Kepala Bidang SD, Kepala Bidang SMP, Kepala Bidang PTK.</p>
        </div>

        <div class="flex flex-col-reverse sm:flex-row items-center justify-end pt-4 gap-3">
            <a href="{{ route('pegawai.index') }}" class="text-gray-500 hover:text-gray-700 font-medium text-sm">Batal</a>
            <button type="submit" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-sm transition">
                Simpan Data
            </button>
        </div>
    </form>
</div>

@endsection