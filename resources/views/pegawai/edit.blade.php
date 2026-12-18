<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pegawai - SPPD</title>
    <script nonce="{{ $cspNonce ?? '' }}">
        (function () {
            try { if (localStorage.getItem("theme") === "dark") document.documentElement.classList.add("dark"); } catch (e) {}
        })();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.3.5" integrity="sha384-7t++RelBZUKYuVklRj4VH35EUtPrDekGESbbngrE48HnxerJNvab7Fb1W+QhFvNa" crossorigin="anonymous" nonce="{{ $cspNonce ?? '' }}"></script>
    <style type="text/tailwindcss">
        @custom-variant dark (&:where(.dark, .dark *));
        @layer base { *, ::before, ::after { border-color: var(--color-gray-200); } }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 dark:bg-slate-950 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-lg w-full max-w-lg overflow-hidden border border-transparent dark:border-slate-800">
        <div class="bg-linear-to-r from-yellow-500 to-orange-500 px-5 sm:px-6 py-4 border-b border-yellow-600">
            <h2 class="text-white font-bold text-lg">Edit Data Pegawai</h2>
        </div>

        <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST" class="p-5 sm:p-6 md:p-8 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_pegawai" value="{{ old('nama_pegawai', $pegawai->nama_pegawai) }}" required
                    class="w-full border-gray-300 dark:border-slate-700 rounded-lg shadow-sm focus:ring-yellow-500 focus:border-yellow-500 px-4 py-2 border bg-white dark:bg-slate-800 text-gray-900 dark:text-slate-100 placeholder:text-gray-400 dark:placeholder:text-slate-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-1">NIP</label>
                <input type="number" name="nip" value="{{ old('nip', $pegawai->nip) }}" placeholder="Kosongkan jika Non-ASN"
                    class="w-full border-gray-300 dark:border-slate-700 rounded-lg shadow-sm focus:ring-yellow-500 focus:border-yellow-500 px-4 py-2 border bg-white dark:bg-slate-800 text-gray-900 dark:text-slate-100 placeholder:text-gray-400 dark:placeholder:text-slate-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-1">Jabatan</label>
                <div class="relative">
                    <select name="jabatan_id" required
                        class="w-full border-gray-300 dark:border-slate-700 rounded-lg shadow-sm focus:ring-yellow-500 focus:border-yellow-500 px-4 py-2 border appearance-none bg-white dark:bg-slate-800 text-gray-900 dark:text-slate-100">
                        <option value="" disabled>-- Pilih Jabatan --</option>

                        @foreach($jabatans as $jabatan)
                            <option value="{{ $jabatan->id }}" {{ $pegawai->jabatan_id == $jabatan->id ? 'selected' : '' }}>
                                {{ $jabatan->nama_jabatan }}
                            </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700 dark:text-slate-300">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-1">Pangkat</label>
                <div class="relative">
                    <select name="pangkat_id" required
                        class="w-full border-gray-300 dark:border-slate-700 rounded-lg shadow-sm focus:ring-yellow-500 focus:border-yellow-500 px-4 py-2 border appearance-none bg-white dark:bg-slate-800 text-gray-900 dark:text-slate-100">
                        <option value="" disabled>-- Pilih Pangkat --</option>

                        @foreach($pangkats as $pangkat)
                            <option value="{{ $pangkat->id }}" {{ old('pangkat_id', $pegawai->pangkat_id) == $pangkat->id ? 'selected' : '' }}>
                                {{ $pangkat->nama_pangkat }}
                            </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700 dark:text-slate-300">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-1">Golongan</label>
                <div class="relative">
                    <select name="golongan_id" required
                        class="w-full border-gray-300 dark:border-slate-700 rounded-lg shadow-sm focus:ring-yellow-500 focus:border-yellow-500 px-4 py-2 border appearance-none bg-white dark:bg-slate-800 text-gray-900 dark:text-slate-100">
                        <option value="" disabled>-- Pilih Golongan --</option>

                        @foreach($golongans as $golongan)
                            <option value="{{ $golongan->id }}" {{ old('golongan_id', $pegawai->golongan_id) == $golongan->id ? 'selected' : '' }}>
                                {{ $golongan->nama_golongan }}
                            </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700 dark:text-slate-300">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-1">Jabatan dalam Kepegawaian</label>
                <input type="text" name="jabatan_kepegawaian" value="{{ old('jabatan_kepegawaian', $pegawai->jabatan_kepegawaian) }}"
                    placeholder="Contoh: Sekretaris, Kepala Bidang PAUD, Kepala Bidang SD"
                    class="w-full border-gray-300 dark:border-slate-700 rounded-lg shadow-sm focus:ring-yellow-500 focus:border-yellow-500 px-4 py-2 border bg-white dark:bg-slate-800 text-gray-900 dark:text-slate-100 placeholder:text-gray-400 dark:placeholder:text-slate-500">
                <p class="text-xs text-gray-400 dark:text-slate-500 mt-1">Dapat diisi manual oleh admin, misalnya: Sekretaris, Kepala Bidang PAUD, Kepala Bidang SD, Kepala Bidang SMP, Kepala Bidang PTK.</p>
            </div>

            <div class="flex flex-col-reverse sm:flex-row items-center justify-end pt-4 gap-3">
                <a href="{{ route('pegawai.index') }}" class="text-gray-500 dark:text-slate-400 hover:text-gray-700 dark:hover:text-slate-200 font-medium text-sm">Batal</a>
                <button type="submit" class="w-full sm:w-auto bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded-lg shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</body>

</html>
