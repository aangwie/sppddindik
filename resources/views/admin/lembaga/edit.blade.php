@extends('layouts.app')
@section('title', 'Edit Lembaga')
@section('header_title', 'Edit Data Lembaga')
@section('content')

    <div class="w-full max-w-2xl mx-auto bg-white rounded-xl shadow-lg p-5 sm:p-8">
        <h2 class="text-xl sm:text-2xl font-bold mb-6 text-gray-800">Edit Data Lembaga</h2>

        @if($errors->any())
            <div class="mb-5 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-sm text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('lembaga.update', $lembaga->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Kode Lembaga (Tidak dapat diubah)</label>
                <input type="text" value="{{ $lembaga->kode_lembaga }}" disabled
                    class="w-full bg-gray-200 text-gray-600 border border-gray-200 rounded-sm py-3 px-4 leading-tight cursor-not-allowed">
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lembaga</label>
                <input type="text" name="nama_lembaga" value="{{ old('nama_lembaga', $lembaga->nama_lembaga) }}" required
                    class="w-full bg-gray-50 text-gray-700 border border-gray-300 rounded-sm py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-blue-500">
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Email Lembaga</label>
                <input type="email" name="email_lembaga" value="{{ old('email_lembaga', $lembaga->email_lembaga) }}"
                    class="w-full bg-gray-50 text-gray-700 border border-gray-300 rounded-sm py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-blue-500">
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Alamat Lengkap</label>
                <textarea name="alamat_lembaga" rows="3" required
                    class="w-full bg-gray-50 text-gray-700 border border-gray-300 rounded-sm py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-blue-500">{{ old('alamat_lembaga', $lembaga->alamat_lembaga) }}</textarea>
            </div>

            <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-2">
                <a href="{{ route('lembaga.index') }}" class="text-gray-500 hover:text-gray-700 font-medium py-2">Batal</a>
                <button type="submit" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition shadow-md">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

@endsection
