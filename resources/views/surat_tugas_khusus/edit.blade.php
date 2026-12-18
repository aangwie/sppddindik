@extends('layouts.app')

@section('title', 'Edit Surat Tugas Khusus')
@section('header_title', 'Perbarui Surat Tugas Khusus')

@section('content')

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" integrity="sha384-OXVF05DQEe311p6ohU11NwlnX08FzMCsyoXzGOaL+83dKAb3qS17yZJxESl8YrJQ" crossorigin="anonymous" />
    <style>
        .select2-container .select2-selection--multiple {
            min-height: 45px !important;
            border: 1px solid #d1d5db !important;
            border-radius: 0.75rem !important;
            padding: 5px !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #fff7ed !important;
            border: 1px solid #fed7aa !important;
            color: #9a3412 !important;
            border-radius: 0.375rem !important;
            padding: 2px 8px;
        }

        .select2-container--default.select2-container--focus .select2-selection--multiple {
            border-color: #f97316 !important;
            box-shadow: 0 0 0 2px rgba(249, 115, 22, 0.2);
        }
    </style>

    <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">

        <div class="px-4 sm:px-8 py-5 sm:py-6 border-b border-gray-100 bg-orange-50 flex flex-wrap justify-between items-center gap-2">
            <div>
                <h2 class="text-lg font-bold text-orange-800">Edit Data Surat Tugas Khusus</h2>
                <div class="flex items-center gap-2 mt-1">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-orange-100 text-orange-800 border border-orange-200">
                        Tahun Anggaran {{ $tahunAnggaran }}
                    </span>
                </div>
            </div>
            <a href="{{ route('surat_tugas_khusus.index') }}"
                class="text-sm text-gray-500 hover:text-orange-600 transition font-medium">
                &larr; Batal
            </a>
        </div>

        @if (isset($errors) && $errors->any())
            <div class="mx-4 sm:mx-8 mt-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-sm">
                <div class="font-bold mb-2">Terjadi kesalahan:</div>
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('surat_tugas_khusus.update', $sppd->id) }}" method="POST" class="p-4 sm:p-8 space-y-8">
            @csrf
            @method('PUT')

            <div>
                <h3 class="text-orange-600 font-bold border-b border-orange-100 pb-2 mb-4">KOP Surat Terpilih</h3>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Pilih KOP Surat Khusus</label>
                    <select name="kop_khusus_id" required
                        class="w-full border-gray-300 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-orange-500 outline-none bg-white">
                        <option value="" disabled {{ old('kop_khusus_id', $sppd->kop_khusus_id) ? '' : 'selected' }}>-- Pilih KOP Surat --</option>
                        @foreach($kopKhususes as $kop)
                            <option value="{{ $kop->id }}" {{ old('kop_khusus_id', $sppd->kop_khusus_id) == $kop->id ? 'selected' : '' }}>
                                {{ $kop->nama_lembaga }}
                            </option>
                        @endforeach
                        @if($kopKhusus && $kopKhususes->where('id', $kopKhusus->id)->isEmpty())
                            <option value="{{ $kopKhusus->id }}" selected>{{ $kopKhusus->nama_lembaga }}</option>
                        @endif
                    </select>
                    <p class="text-xs text-gray-500 mt-2">KOP ini akan digunakan pada bagian kop saat surat dicetak.</p>
                </div>
            </div>

            <div>
                <h3 class="text-orange-600 font-bold border-b border-orange-100 pb-2 mb-4 flex items-center justify-between">
                    <span>I. Identitas Surat</span>
                    <span class="text-xs font-semibold text-gray-500">Tahun Anggaran: <strong class="text-orange-700">{{ $tahunAnggaran }}</strong></span>
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Tahun Anggaran</label>
                        <select name="tahun_anggaran" required
                            class="w-full border-gray-300 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-orange-500 outline-none font-bold text-orange-700 bg-white">
                            @foreach($tahunList as $thn)
                                <option value="{{ $thn }}" {{ old('tahun_anggaran', $tahunAnggaran) == $thn ? 'selected' : '' }}>
                                    Tahun Anggaran {{ $thn }} {{ $thn == date('Y') ? '(Tahun Berjalan)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        @include('sppd.partials.nomor_surat', ['theme' => 'orange'])
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Tanggal Surat</label>
                        <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', is_string($sppd->tanggal_surat) ? $sppd->tanggal_surat : $sppd->tanggal_surat->format('Y-m-d')) }}"
                            required
                            class="w-full border-gray-300 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-orange-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Tempat Terbit</label>
                        <input type="text" name="tempat_terbit" value="{{ old('tempat_terbit', $sppd->tempat_terbit) }}"
                            required
                            class="w-full border-gray-300 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-orange-500 outline-none">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Pejabat Penandatangan</label>
                        <select name="pejabat_penerbit" required
                            class="w-full border-gray-300 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-orange-500 outline-none bg-white">
                            @foreach($pejabats as $pejabat)
                                <option value="{{ $pejabat->nama_pegawai }}" {{ old('pejabat_penerbit', $sppd->pejabat_penerbit) == $pejabat->nama_pegawai ? 'selected' : '' }}>
                                    {{ $pejabat->nama_pegawai }} ({{ $pejabat->jabatan->nama_jabatan ?? '-' }}{{ $pejabat->jabatan_kepegawaian ? ' - ' . $pejabat->jabatan_kepegawaian : '' }})
                                </option>
                            @endforeach
                            @if($pejabats->where('nama_pegawai', $sppd->pejabat_penerbit)->isEmpty())
                                <option value="{{ $sppd->pejabat_penerbit }}" selected>{{ $sppd->pejabat_penerbit }}</option>
                            @endif
                        </select>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-orange-600 font-bold border-b border-orange-100 pb-2 mb-4">II. Pegawai Yang Diperintah</h3>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Pegawai (Bisa Lebih dari Satu)</label>
                    <select name="pegawai_ids[]" class="select2-pegawai w-full" multiple="multiple" required>
                        @foreach($pegawais as $pegawai)
                            <option value="{{ $pegawai->id }}" {{ in_array($pegawai->id, old('pegawai_ids', $sppd->pegawais->pluck('id')->toArray())) ? 'selected' : '' }}>
                                {{ $pegawai->nama_pegawai }} (NIP: {{ $pegawai->nip }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <h3 class="text-orange-600 font-bold border-b border-orange-100 pb-2 mb-4">III. Dasar & Tujuan</h3>

                <div class="bg-orange-50/80 border border-orange-200 rounded-xl p-4 mb-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-orange-800 uppercase tracking-wider flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Dasar Hukum Otomatis (Tahun Anggaran {{ $tahunAnggaran }}):
                        </span>
                        <a href="{{ route('dasar_hukum.index', ['tahun' => $tahunAnggaran, 'kode_lembaga' => $lembaga->kode_lembaga ?? $sppd->kode_lembaga]) }}" target="_blank"
                            class="text-xs text-orange-600 hover:text-orange-800 hover:underline font-semibold flex items-center gap-1">
                            <span>Kelola Dasar Hukum</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        </a>
                    </div>

                    @if(!empty($dasarHukumList))
                        <ol class="list-decimal list-inside text-xs text-orange-950 space-y-1.5 bg-white/80 rounded-lg p-3 border border-orange-100">
                            @foreach($dasarHukumList as $item)
                                <li class="leading-relaxed">{{ $item }}</li>
                            @endforeach
                        </ol>
                        <p class="text-[11px] text-gray-500 mt-2 italic">
                            * Dasar hukum di atas akan tercetak otomatis saat mencetak Surat Tugas.
                        </p>
                    @else
                        <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 text-xs text-amber-800 flex items-start gap-2">
                            <svg class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            <div>
                                <p class="font-semibold">Belum ada Dasar Hukum untuk Tahun Anggaran {{ $tahunAnggaran }}.</p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Dasar Surat (Spesifik/Surat Undangan)</label>
                        <textarea name="dasar_surat" rows="2" required
                            class="w-full border-gray-300 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-orange-500 outline-none">{{ old('dasar_surat', $sppd->dasar_surat) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Maksud / Tujuan Perjalanan</label>
                        <textarea name="maksud_tujuan" rows="2" required
                            class="w-full border-gray-300 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-orange-500 outline-none">{{ old('maksud_tujuan', $sppd->maksud_tujuan) }}</textarea>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-orange-600 font-bold border-b border-orange-100 pb-2 mb-4">IV. Detail Pelaksanaan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Asal Keberangkatan</label>
                        <input type="text" name="asal_keberangkatan"
                            value="{{ old('asal_keberangkatan', $sppd->asal_keberangkatan) }}" required
                            class="w-full border-gray-300 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-orange-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Tempat Tujuan (Kota/Lokasi)</label>
                        <input type="text" name="tempat_tujuan" value="{{ old('tempat_tujuan', $sppd->tempat_tujuan) }}"
                            required
                            class="w-full border-gray-300 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-orange-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Hari Pelaksanaan</label>
                        <input type="text" name="hari_pelaksanaan"
                            value="{{ old('hari_pelaksanaan', $sppd->hari_pelaksanaan) }}" placeholder="Contoh: Senin"
                            required
                            class="w-full border-gray-300 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-orange-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Waktu Pelaksanaan</label>
                        <input type="text" name="waktu_pelaksanaan"
                            value="{{ old('waktu_pelaksanaan', $sppd->waktu_pelaksanaan) }}"
                            placeholder="Contoh: 08.00 - Selesai" required
                            class="w-full border-gray-300 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-orange-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-orange-800 mb-2">Tanggal Berangkat</label>
                        <input type="date" name="tanggal_berangkat" value="{{ old('tanggal_berangkat', is_string($sppd->tanggal_berangkat) ? $sppd->tanggal_berangkat : $sppd->tanggal_berangkat->format('Y-m-d')) }}" required
                            class="w-full border-orange-200 bg-orange-50 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-orange-500 outline-none text-gray-700">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-orange-800 mb-2">Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', is_string($sppd->tanggal_kembali) ? $sppd->tanggal_kembali : $sppd->tanggal_kembali->format('Y-m-d')) }}" required
                            class="w-full border-orange-200 bg-orange-50 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-orange-500 outline-none text-gray-700">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-orange-600 font-bold border-b border-orange-100 pb-2 mb-4">V. Transportasi & Anggaran</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Jenis Kendaraan</label>
                        <select name="jenis_kendaraan" required
                            class="w-full border-gray-300 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-orange-500 outline-none bg-white">
                            <option value="Kendaraan Dinas" {{ old('jenis_kendaraan', $sppd->jenis_kendaraan) == 'Kendaraan Dinas' ? 'selected' : '' }}>Kendaraan Dinas</option>
                            <option value="Kendaraan Umum" {{ old('jenis_kendaraan', $sppd->jenis_kendaraan) == 'Kendaraan Umum' ? 'selected' : '' }}>Kendaraan Umum</option>
                            <option value="Kendaraan Pribadi" {{ old('jenis_kendaraan', $sppd->jenis_kendaraan) == 'Kendaraan Pribadi' ? 'selected' : '' }}>Kendaraan Pribadi</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Kode Rekening</label>
                        <input type="text" name="kode_rekening" value="{{ old('kode_rekening', $sppd->kode_rekening) }}"
                            class="w-full border-gray-300 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-orange-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Kode Instansi</label>
                        <input type="text" name="instansi_tujuan"
                            value="{{ old('instansi_tujuan', $sppd->instansi_tujuan) }}"
                            class="w-full border-gray-300 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-orange-500 outline-none">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Keterangan Tambahan</label>
                    <textarea name="keterangan" rows="2"
                        class="w-full border-gray-300 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-orange-500 outline-none">{{ old('keterangan', $sppd->keterangan) }}</textarea>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex justify-end gap-3">
                <a href="{{ route('surat_tugas_khusus.index') }}"
                    class="px-6 py-3 bg-gray-200 text-gray-700 font-bold rounded-xl hover:bg-gray-300 transition">Batal</a>
                <button type="submit"
                    class="px-8 py-3 bg-orange-600 text-white font-bold rounded-xl shadow-lg hover:bg-orange-700 transition hover:-translate-y-1">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" integrity="sha384-d3UHjPdzJkZuk5H3qKYMLRyWLAQBJbby2yr2Q58hXXtAGF8RSNO9jpLDlKKPv5v3" crossorigin="anonymous" nonce="{{ $cspNonce ?? '' }}"></script>
    <script nonce="{{ $cspNonce ?? '' }}">
        $(document).ready(function () {
            $('.select2-pegawai').select2({
                placeholder: "Cari dan Pilih Pegawai...",
                allowClear: true,
                width: '100%'
            });

            function updateNomorSuratPreview() {
                var parts = [
                    $('#kode_klasifikasi').val(),
                    $('#nomor_surat_urut').val(),
                    $('#kode_lembaga_surat').val(),
                    $('#tahun_surat').val()
                ];
                $('#nomor-surat-preview').text(parts.join('/'));
            }

            $('#kode_klasifikasi').on('change', updateNomorSuratPreview);
            $('.nomor-surat-part').on('input', updateNomorSuratPreview);
            updateNomorSuratPreview();
        });
    </script>

@endsection
