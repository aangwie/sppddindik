@extends('layouts.app')
@section('title', 'Edit Golongan')
@section('header_title', 'Edit Golongan')
@section('content')
    <div class="bg-white p-5 sm:p-8 rounded-xl shadow-lg w-full max-w-md mx-auto">
        <h2 class="text-xl font-bold mb-4 text-teal-600">Edit Nama Golongan</h2>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border-l-4 border-red-500 text-red-700 p-3 rounded-sm text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('master.golongan.update', $golongan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Golongan</label>
                <input type="text" name="nama_golongan" value="{{ old('nama_golongan', $golongan->nama_golongan) }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2">
                <a href="{{ route('master.index') }}" class="px-4 py-2 text-center text-gray-500 hover:bg-gray-100 rounded-lg">Batal</a>
                <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
