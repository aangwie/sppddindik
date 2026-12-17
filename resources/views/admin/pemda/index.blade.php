@extends('layouts.app')
@section('title', 'Profil Pemda')
@section('header_title', 'Profil Pemerintah Daerah')
@section('content')
    <div class="max-w-4xl mx-auto">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-sm shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="bg-linear-to-r from-slate-700 to-slate-800 px-6 py-4 border-b border-slate-600">
                <h2 class="text-white font-bold text-lg flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                    Edit Pemerintah Daerah
                </h2>
                <p class="text-gray-500 text-sm">Pengaturan Kop Surat dan Identitas Daerah.</p>
            </div>

            <form action="{{ route('pemda.update') }}" method="POST" enctype="multipart/form-data" class="p-8">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                    <div class="col-span-1 flex flex-col items-center">
                        <label class="block text-sm font-bold text-gray-700 mb-3">Logo Daerah</label>

                        <div class="relative group">
                            <div
                                class="w-48 h-48 border-2 border-dashed border-gray-300 rounded-xl flex items-center justify-center bg-gray-50 overflow-hidden relative">
                                <img id="logo-preview"
                                    src="{{ $pemda->logo ? asset('storage/' . $pemda->logo) : 'https://via.placeholder.com/150?text=No+Logo' }}"
                                    class="object-contain h-full w-full p-2" alt="Logo Preview"
                                    onerror="console.log('Gagal memuat: ' + this.src)">

                                <div
                                    class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300">
                                    <p class="text-white text-xs font-bold">Ganti Logo</p>
                                </div>
                            </div>

                            <input type="file" name="logo" id="logo-input" accept="image/*"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                onchange="previewImage(event)">
                        </div>
                        <p class="text-xs text-gray-500 mt-2 text-center">Klik gambar untuk mengubah.<br>Format: JPG/PNG,
                            Max: 2MB</p>
                    </div>

                    <div class="col-span-1 md:col-span-2 space-y-5">

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Pemerintah Daerah</label>
                            <input type="text" name="nama_pemda" value="{{ old('nama_pemda', $pemda->nama_pemda) }}"
                                required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-slate-500 focus:outline-none transition"
                                placeholder="Contoh: PEMERINTAH KABUPATEN BOGOR">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Kantor Pusat</label>
                            <textarea name="alamat_pemda" rows="4" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-slate-500 focus:outline-none transition"
                                placeholder="Alamat lengkap untuk Kop Surat...">{{ old('alamat_pemda', $pemda->alamat_pemda) }}</textarea>
                        </div>

                        <div class="pt-4 flex justify-end">
                            <button type="submit"
                                class="bg-slate-800 hover:bg-slate-900 text-white font-bold py-3 px-8 rounded-lg shadow-lg hover:shadow-xl transition  hover:-translate-y-1">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function () {
                const output = document.getElementById('logo-preview');
                output.src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>

@endsection