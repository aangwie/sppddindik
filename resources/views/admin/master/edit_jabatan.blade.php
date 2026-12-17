@extends('layouts.app')
@section('title', 'Edit Jabatan')
@section('header_title', 'Edit Jabatan')
@section('content')
    <div class="bg-white p-5 sm:p-8 rounded-xl shadow-lg w-full max-w-md mx-auto">
        <h2 class="text-xl font-bold mb-4 text-blue-600">Edit Nama Jabatan</h2>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border-l-4 border-red-500 text-red-700 p-3 rounded-sm text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('master.jabatan.update', $jabatan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Jabatan</label>
                <input type="text" name="nama_jabatan" value="{{ old('nama_jabatan', $jabatan->nama_jabatan) }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2">
                <a href="{{ route('master.index') }}" class="px-4 py-2 text-center text-gray-500 hover:bg-gray-100 rounded-lg">Batal</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
