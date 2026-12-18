@php
    $existingLogo = isset($kopKhusus) && $kopKhusus && $kopKhusus->logo ? asset('storage/' . $kopKhusus->logo) : null;
@endphp

@if($errors->any())
    <div class="mb-5 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-sm text-sm dark:bg-red-900/20 dark:text-red-300">
        <ul class="list-disc pl-5 space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="p-5 sm:p-8 space-y-6">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label class="block text-sm font-bold text-gray-700 dark:text-slate-200 mb-2">Logo</label>
            <div class="relative w-full max-w-[220px] h-44 border-2 border-dashed border-gray-300 dark:border-slate-600 rounded-xl bg-gray-50 dark:bg-slate-900 flex items-center justify-center overflow-hidden">
                <img id="logo-preview" src="{{ $existingLogo ?? '' }}" alt="Preview Logo"
                    class="object-contain h-full w-full p-3 {{ $existingLogo ? '' : 'hidden' }}">
                <div id="logo-placeholder" class="flex flex-col items-center justify-center text-gray-400 {{ $existingLogo ? 'hidden' : '' }}">
                    <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span class="text-xs font-medium">Belum ada logo</span>
                </div>
            </div>
            <input type="file" name="logo" id="logo-input" accept="image/jpeg,image/png,image/jpg"
                class="mt-3 block w-full text-xs text-gray-500 dark:text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-slate-800 dark:file:text-blue-300">
            <p class="text-[11px] text-gray-400 mt-1.5">Format JPG/PNG, maksimal 2 MB. Kosongkan saat edit jika tidak ingin mengganti logo.</p>
        </div>

        <div class="md:col-span-2 space-y-5">
            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-slate-200 mb-2">Nama Lembaga</label>
                <input type="text" name="nama_lembaga" required
                    value="{{ old('nama_lembaga', $kopKhusus->nama_lembaga ?? '') }}"
                    placeholder="Contoh: DINAS PENDIDIKAN DAN KEBUDAYAAN"
                    class="w-full border border-gray-300 dark:border-slate-600 rounded-xl px-4 py-3 bg-white dark:bg-slate-900 text-gray-800 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-slate-200 mb-2">Alamat Lembaga</label>
                <textarea name="alamat_lembaga" rows="4" required
                    placeholder="Contoh: Jl. Pendidikan No. 1, Pacitan, Jawa Timur"
                    class="w-full border border-gray-300 dark:border-slate-600 rounded-xl px-4 py-3 bg-white dark:bg-slate-900 text-gray-800 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:outline-none transition">{{ old('alamat_lembaga', $kopKhusus->alamat_lembaga ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <div class="pt-2 border-t border-gray-100 dark:border-slate-700 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
        <a href="{{ route('kop_khusus.index') }}"
            class="px-5 py-3 text-center text-gray-600 dark:text-slate-300 bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 rounded-xl font-semibold transition">
            Batal
        </a>
        <button type="submit"
            class="px-7 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md hover:-translate-y-0.5 transition">
            {{ $submitLabel }}
        </button>
    </div>
</form>

<script nonce="{{ $cspNonce ?? '' }}">
    (function () {
        var input = document.getElementById('logo-input');
        var preview = document.getElementById('logo-preview');
        var placeholder = document.getElementById('logo-placeholder');
        if (!input || !preview || !placeholder) return;

        input.addEventListener('change', function (event) {
            var file = event.target.files && event.target.files[0];
            if (!file) return;

            var reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        });
    })();
</script>
