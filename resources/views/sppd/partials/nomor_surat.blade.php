@php
    $theme = $theme ?? 'blue';
    $ringClass = $theme === 'orange' ? 'focus:ring-orange-500' : 'focus:ring-blue-500';
    $previewClass = $theme === 'orange'
        ? 'bg-orange-50 border-orange-200 text-orange-800'
        : 'bg-blue-50 border-blue-200 text-blue-800';

    $selectedKodeKlasifikasi = old('kode_klasifikasi', $nomorParts['kode_klasifikasi'] ?? '800.1.11.1');
    $nomorUrutValue = old('nomor_surat_urut', $nomorParts['nomor_surat_urut'] ?? '');
    $kodeLembagaSuratValue = old('kode_lembaga_surat', $nomorParts['kode_lembaga_surat'] ?? '');
    $tahunSuratValue = old('tahun_surat', $nomorParts['tahun_surat'] ?? date('Y'));

    $kodeKlasifikasiCollection = collect($kodeKlasifikasiList ?? []);
    $hasSelectedKode = $kodeKlasifikasiCollection->contains('kode', $selectedKodeKlasifikasi);
    $kodeKlasifikasiGroups = $kodeKlasifikasiCollection->groupBy(fn ($item) => explode('.', $item['kode'])[0]);
    $previewNomorSurat = implode('/', array_filter([
        $selectedKodeKlasifikasi,
        $nomorUrutValue,
        $kodeLembagaSuratValue,
        $tahunSuratValue,
    ], fn ($part) => $part !== '' && $part !== null));
@endphp

<div>
    <label class="block text-sm font-bold text-gray-700 mb-2">Nomor Surat</label>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1.5">1. Kode Klasifikasi</label>
            <select name="kode_klasifikasi" id="kode_klasifikasi" required
                class="select2-klasifikasi w-full border-gray-300 rounded-xl px-3 py-3 border {{ $ringClass }} outline-none bg-white">
                <option value=""></option>
                @if($selectedKodeKlasifikasi && !$hasSelectedKode)
                    <option value="{{ $selectedKodeKlasifikasi }}" selected>{{ $selectedKodeKlasifikasi }} (Kustom)</option>
                @endif
                @foreach($kodeKlasifikasiGroups as $prefix => $items)
                    @php
                        $top = $items->firstWhere('kode', (string) $prefix);
                        $groupLabel = $prefix . ($top ? ' - ' . $top['nama'] : '');
                    @endphp
                    <optgroup label="{{ $groupLabel }}">
                        @foreach($items as $item)
                            @php $depth = substr_count($item['kode'], '.'); @endphp
                            <option value="{{ $item['kode'] }}" {{ $selectedKodeKlasifikasi == $item['kode'] ? 'selected' : '' }}>
                                {!! str_repeat('&nbsp;&nbsp;&nbsp;', $depth) !!}{{ $item['kode'] }} — {{ \Illuminate\Support\Str::limit($item['nama'], 110) }}
                            </option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1.5">2. Nomor Surat</label>
            <input type="text" name="nomor_surat_urut" id="nomor_surat_urut" value="{{ $nomorUrutValue }}"
                placeholder="Contoh: 2324" required autocomplete="off"
                class="nomor-surat-part w-full border-gray-300 rounded-xl px-4 py-3 border {{ $ringClass }} outline-none">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1.5">3. Kode Lembaga</label>
            <input type="text" name="kode_lembaga_surat" id="kode_lembaga_surat" value="{{ $kodeLembagaSuratValue }}"
                placeholder="Contoh: 408.37" required autocomplete="off"
                class="nomor-surat-part w-full border-gray-300 rounded-xl px-4 py-3 border {{ $ringClass }} outline-none">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1.5">4. Tahun</label>
            <input type="text" name="tahun_surat" id="tahun_surat" value="{{ $tahunSuratValue }}"
                placeholder="2026" required inputmode="numeric" pattern="\d{4}" maxlength="4" autocomplete="off"
                class="nomor-surat-part w-full border-gray-300 rounded-xl px-4 py-3 border {{ $ringClass }} outline-none">
        </div>
    </div>

    <div class="mt-3 {{ $previewClass }} border rounded-xl px-4 py-3 flex flex-wrap items-center gap-2">
        <span class="text-xs font-semibold uppercase tracking-wide opacity-80">Nomor Surat Lengkap:</span>
        <span id="nomor-surat-preview" class="font-mono font-bold text-sm sm:text-base break-all">{{ $previewNomorSurat }}</span>
    </div>
    <p class="text-[11px] text-gray-500 mt-1.5">
        Format cetak: Kode Klasifikasi / Nomor Surat / Kode Lembaga / Tahun. Pilih kode klasifikasi dari daftar atau ketik sendiri, lalu lengkapi bagian lainnya secara manual. Tahun default mengikuti tahun berjalan dan tetap bisa diubah.
    </p>
</div>
