@php
    $theme = $theme ?? 'blue';
    $ringClass = $theme === 'orange' ? 'focus:ring-orange-500' : 'focus:ring-blue-500';
    $previewClass = $theme === 'orange'
        ? 'bg-orange-50 border-orange-200 text-orange-800'
        : 'bg-blue-50 border-blue-200 text-blue-800';

    $selectedKodeKlasifikasi = (string) old('kode_klasifikasi', $nomorParts['kode_klasifikasi'] ?? '800.1.11.1');
    $nomorUrutValue = old('nomor_surat_urut', $nomorParts['nomor_surat_urut'] ?? '');
    $kodeLembagaSuratValue = old('kode_lembaga_surat', $nomorParts['kode_lembaga_surat'] ?? '');
    $tahunSuratValue = old('tahun_surat', $nomorParts['tahun_surat'] ?? date('Y'));

    $kodeKlasifikasiCollection = collect($kodeKlasifikasiList ?? []);
    $hasSelectedKode = $kodeKlasifikasiCollection->contains('kode', $selectedKodeKlasifikasi);
    $initialKodeMode = ($selectedKodeKlasifikasi !== '' && !$hasSelectedKode) ? 'manual' : 'otomatis';
    $kodeKlasifikasiGroups = $kodeKlasifikasiCollection->groupBy(fn ($item) => explode('.', $item['kode'])[0]);
    $previewNomorSurat = implode('/', array_filter([
        $selectedKodeKlasifikasi,
        $nomorUrutValue,
        $kodeLembagaSuratValue,
        $tahunSuratValue,
    ], fn ($part) => $part !== '' && $part !== null));
@endphp

<style>
    .nomor-surat-klasifikasi .select2-container { width: 100% !important; }
    .nomor-surat-klasifikasi .select2-selection--single {
        height: 46px !important;
        border: 1px solid #d1d5db !important;
        border-radius: 0.75rem !important;
        background-color: #ffffff !important;
        display: flex !important;
        align-items: center !important;
        padding: 0 0.75rem !important;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .nomor-surat-klasifikasi .select2-selection--single:focus,
    .nomor-surat-klasifikasi .select2-container--open .select2-selection--single {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .15) !important;
    }
    .kode-theme-orange .nomor-surat-klasifikasi .select2-selection--single:focus,
    .kode-theme-orange .nomor-surat-klasifikasi .select2-container--open .select2-selection--single {
        border-color: #f97316 !important;
        box-shadow: 0 0 0 3px rgba(249, 115, 22, .15) !important;
    }
    .nomor-surat-klasifikasi .select2-selection--single .select2-selection__rendered {
        padding: 0 1.5rem 0 0 !important;
        margin: 0 !important;
        width: 100%;
        color: #111827 !important;
        font-size: 0.875rem !important;
        font-weight: 500;
        line-height: 1.4 !important;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .nomor-surat-klasifikasi .select2-selection--single .select2-selection__placeholder {
        color: #9ca3af !important;
        font-weight: 400;
    }
    .nomor-surat-klasifikasi .select2-selection--single .select2-selection__arrow {
        height: 44px !important;
        width: 30px !important;
        right: 4px !important;
        top: 0 !important;
    }
    .nomor-surat-klasifikasi .select2-selection--single .select2-selection__arrow b {
        border-color: #6b7280 transparent transparent transparent !important;
        border-width: 5px 4px 0 4px !important;
        margin-left: -4px !important;
        margin-top: -2px !important;
    }
    .nomor-surat-klasifikasi .select2-container--open .select2-selection--single .select2-selection__arrow b {
        border-color: transparent transparent #6b7280 transparent !important;
        border-width: 0 4px 5px 4px !important;
        margin-top: -3px !important;
    }
    .klasifikasi-selected-code {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-weight: 600;
    }
    .klasifikasi-selected-name { color: #6b7280; }

    .klasifikasi-dropdown {
        border: 1px solid #d1d5db !important;
        border-radius: 0.75rem !important;
        box-shadow: 0 18px 35px -15px rgba(15, 23, 42, .28), 0 6px 14px -8px rgba(15, 23, 42, .16) !important;
        overflow: hidden;
        margin-top: 6px;
        z-index: 9999;
    }
    .klasifikasi-dropdown .select2-search--dropdown { padding: 6px 8px 4px !important; }
    .klasifikasi-dropdown .select2-search__field {
        border: 1px solid #d1d5db !important;
        border-radius: 0.5rem !important;
        padding: 0.45rem 0.65rem !important;
        font-size: 0.8125rem !important;
        outline: none !important;
        margin: 0 !important;
        width: 100% !important;
        box-sizing: border-box;
    }
    .klasifikasi-dropdown .select2-search__field:focus {
        border-color: #93c5fd !important;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, .12) !important;
    }
    .klasifikasi-dropdown .select2-results > .select2-results__options { max-height: 300px !important; }
    .klasifikasi-dropdown .select2-results__group {
        padding: 9px 10px 4px !important;
        font-size: 10px !important;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
        color: #64748b !important;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .klasifikasi-dropdown .select2-results__option {
        padding: 7px 10px !important;
        font-size: 0.8125rem !important;
        line-height: 1.3 !important;
        color: #374151;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .klasifikasi-dropdown .select2-results__option--highlighted[aria-selected] {
        background-color: #eff6ff !important;
        color: #1d4ed8 !important;
    }
    .klasifikasi-dropdown .select2-results__option[aria-selected="true"] {
        background-color: #dbeafe !important;
        color: #1e3a8a !important;
        font-weight: 600;
    }
    .klasifikasi-option { display: flex; align-items: center; gap: 8px; min-width: 0; }
    .klasifikasi-option-code {
        flex-shrink: 0;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
        font-weight: 600;
        color: #1d4ed8;
    }
    .klasifikasi-option-name {
        flex: 1;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        color: #4b5563;
        font-size: 12px;
    }

    .kode-mode-toggle { box-shadow: inset 0 1px 2px rgba(15, 23, 42, .04); }
    .kode-mode-btn {
        padding: 2px 7px;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 700;
        line-height: 1.4;
        color: #64748b;
        transition: all .15s ease;
        white-space: nowrap;
    }
    .kode-mode-btn:hover { color: #334155; }
    .kode-mode-btn.is-active {
        background: #ffffff;
        color: #1d4ed8;
        box-shadow: 0 1px 3px rgba(15, 23, 42, .12);
    }
    .kode-theme-orange .kode-mode-btn.is-active { color: #c2410c; }

    .dark .kode-mode-toggle { background-color: #0f172a !important; border-color: #475569 !important; }
    .dark .kode-mode-btn { color: #94a3b8; }
    .dark .kode-mode-btn:hover { color: #e2e8f0; }
    .dark .kode-mode-btn.is-active { background-color: #334155; color: #93c5fd; box-shadow: 0 1px 3px rgba(0, 0, 0, .35); }
    .dark .kode-theme-orange .kode-mode-btn.is-active { color: #fdba74; }
    .dark .nomor-surat-klasifikasi .select2-selection--single { background-color: #0f172a !important; border-color: #475569 !important; }
    .dark .nomor-surat-klasifikasi .select2-selection__rendered { color: #e2e8f0 !important; }
    .dark .nomor-surat-klasifikasi .select2-selection__placeholder { color: #64748b !important; }
    .dark .klasifikasi-selected-name { color: #94a3b8; }
    .dark .klasifikasi-dropdown { background-color: #1e293b !important; border-color: #475569 !important; }
    .dark .klasifikasi-dropdown .select2-search__field { background-color: #0f172a !important; color: #e2e8f0 !important; border-color: #475569 !important; }
    .dark .klasifikasi-dropdown .select2-results__group { color: #94a3b8 !important; }
    .dark .klasifikasi-dropdown .select2-results__option { color: #e2e8f0; }
    .dark .klasifikasi-dropdown .select2-results__option--highlighted[aria-selected] { background-color: #334155 !important; color: #bfdbfe !important; }
    .dark .klasifikasi-dropdown .select2-results__option[aria-selected="true"] { background-color: rgba(37, 99, 235, .25) !important; color: #bfdbfe !important; }
    .dark .klasifikasi-option-code { color: #93c5fd; }
    .dark .klasifikasi-option-name { color: #94a3b8; }
</style>

<div class="nomor-surat-wrapper kode-theme-{{ $theme }}">
    <label class="block text-sm font-bold text-gray-700 mb-2">Nomor Surat</label>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="nomor-surat-klasifikasi" data-initial-mode="{{ $initialKodeMode }}">
            <div class="flex items-center justify-between gap-2 mb-1.5">
                <label for="kode_klasifikasi_manual" class="block text-xs font-semibold text-gray-500">1. Kode Klasifikasi</label>
                <div class="kode-mode-toggle inline-flex items-center rounded-lg border border-gray-200 bg-gray-100 p-0.5" role="group" aria-label="Mode input kode klasifikasi">
                    <button type="button" data-kode-mode="manual"
                        class="kode-mode-btn {{ $initialKodeMode === 'manual' ? 'is-active' : '' }}"
                        aria-pressed="{{ $initialKodeMode === 'manual' ? 'true' : 'false' }}">Manual</button>
                    <button type="button" data-kode-mode="otomatis"
                        class="kode-mode-btn {{ $initialKodeMode === 'otomatis' ? 'is-active' : '' }}"
                        aria-pressed="{{ $initialKodeMode === 'otomatis' ? 'true' : 'false' }}">Otomatis</button>
                </div>
            </div>

            <input type="hidden" name="kode_klasifikasi" id="kode_klasifikasi" value="{{ $selectedKodeKlasifikasi }}">

            <div class="kode-mode-panel {{ $initialKodeMode !== 'manual' ? 'hidden' : '' }}" data-kode-panel="manual">
                <input type="text" id="kode_klasifikasi_manual" value="{{ $selectedKodeKlasifikasi }}"
                    placeholder="Ketik kode klasifikasi..." autocomplete="off"
                    class="w-full border-gray-300 rounded-xl px-4 py-3 border {{ $ringClass }} outline-none">
            </div>

            <div class="kode-mode-panel {{ $initialKodeMode !== 'otomatis' ? 'hidden' : '' }}" data-kode-panel="otomatis">
                <select id="kode_klasifikasi_otomatis"
                    class="select2-klasifikasi w-full border-gray-300 rounded-xl px-3 py-3 border {{ $ringClass }} outline-none bg-white">
                    <option value=""></option>
                    @foreach($kodeKlasifikasiGroups as $prefix => $items)
                        @php
                            $top = $items->firstWhere('kode', (string) $prefix);
                            $groupLabel = $prefix . ($top ? ' - ' . $top['nama'] : '');
                        @endphp
                        <optgroup label="{{ $groupLabel }}">
                            @foreach($items as $item)
                                <option value="{{ $item['kode'] }}"
                                    data-kode="{{ $item['kode'] }}"
                                    data-nama="{{ $item['nama'] }}"
                                    data-depth="{{ substr_count($item['kode'], '.') }}"
                                    {{ $selectedKodeKlasifikasi == $item['kode'] ? 'selected' : '' }}>
                                    {{ $item['kode'] }} — {{ $item['nama'] }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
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
        Format cetak: Kode Klasifikasi / Nomor Surat / Kode Lembaga / Tahun. Gunakan mode Otomatis untuk memilih kode klasifikasi dari daftar, atau mode Manual untuk mengetik sendiri. Tahun default mengikuti tahun berjalan dan tetap bisa diubah.
    </p>
</div>

<script nonce="{{ $cspNonce ?? '' }}">
(function () {
    var root = document.querySelector('.nomor-surat-klasifikasi');
    if (!root) return;

    var hiddenInput = root.querySelector('#kode_klasifikasi');
    var manualInput = root.querySelector('#kode_klasifikasi_manual');
    var autoSelect = root.querySelector('#kode_klasifikasi_otomatis');
    var buttons = root.querySelectorAll('[data-kode-mode]');
    var panels = {
        manual: root.querySelector('[data-kode-panel="manual"]'),
        otomatis: root.querySelector('[data-kode-panel="otomatis"]')
    };
    var mode = root.getAttribute('data-initial-mode') === 'manual' ? 'manual' : 'otomatis';

    function notifyChange() {
        if (window.jQuery) {
            window.jQuery(hiddenInput).trigger('change');
        } else {
            hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }

    function syncHiddenFromActive() {
        hiddenInput.value = mode === 'manual'
            ? (manualInput.value || '').trim()
            : (autoSelect.value || '');
    }

    function applyMode(nextMode) {
        mode = nextMode === 'manual' ? 'manual' : 'otomatis';

        buttons.forEach(function (button) {
            var active = button.getAttribute('data-kode-mode') === mode;
            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        panels.manual.classList.toggle('hidden', mode !== 'manual');
        panels.otomatis.classList.toggle('hidden', mode !== 'otomatis');

        if (mode === 'manual' && hiddenInput.value !== '' && manualInput.value.trim() === '') {
            manualInput.value = hiddenInput.value;
        }

        syncHiddenFromActive();
        notifyChange();
    }

    function handleManualInput() {
        if (mode !== 'manual') return;
        hiddenInput.value = (manualInput.value || '').trim();
        notifyChange();
    }

    function handleAutoChange() {
        if (mode !== 'otomatis') return;
        hiddenInput.value = autoSelect.value || '';
        manualInput.value = autoSelect.value || '';
        notifyChange();
    }

    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            var nextMode = button.getAttribute('data-kode-mode');
            if (nextMode === mode) return;

            if (nextMode === 'manual') {
                manualInput.value = hiddenInput.value || '';
            } else {
                var currentValue = hiddenInput.value;
                var hasMatch = Array.prototype.some.call(autoSelect.options, function (option) {
                    return option.value === currentValue;
                });

                autoSelect.value = hasMatch ? currentValue : '';
                if (window.jQuery && window.jQuery(autoSelect).data('select2')) {
                    window.jQuery(autoSelect).trigger('change.select2');
                    window.jQuery(autoSelect).select2('close');
                }
            }

            applyMode(nextMode);
        });
    });

    if (window.jQuery) {
        window.jQuery(manualInput).on('input', handleManualInput);
        window.jQuery(autoSelect).on('change', handleAutoChange);
    } else {
        manualInput.addEventListener('input', handleManualInput);
        autoSelect.addEventListener('change', handleAutoChange);
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (!window.jQuery || !window.jQuery.fn.select2) return;

        window.jQuery(autoSelect).select2({
            placeholder: "Cari kode atau nama klasifikasi...",
            allowClear: true,
            width: '100%',
            dropdownCssClass: 'klasifikasi-dropdown',
            templateResult: function (data) {
                if (data.loading || !data.id) return data.text;

                var $option = data.element ? window.jQuery(data.element) : null;
                var kode = $option && $option.data('kode') ? $option.data('kode') : data.id;
                var nama = $option ? ($option.data('nama') || '') : '';
                var depth = $option ? parseInt($option.data('depth') || 0, 10) : 0;

                var $row = window.jQuery('<div class="klasifikasi-option"></div>')
                    .css('padding-left', (depth * 12) + 'px');
                $row.append(window.jQuery('<span class="klasifikasi-option-code"></span>').text(kode));
                if (nama) {
                    $row.append(window.jQuery('<span class="klasifikasi-option-name"></span>').text(nama));
                }
                $row.attr('title', kode + (nama ? ' — ' + nama : ''));

                return $row;
            },
            templateSelection: function (data) {
                if (!data.id) return data.text || '';

                var $option = data.element ? window.jQuery(data.element) : null;
                var kode = $option && $option.data('kode') ? $option.data('kode') : data.id;
                var nama = $option ? ($option.data('nama') || '') : '';

                var $selected = window.jQuery('<span class="klasifikasi-selected"></span>');
                $selected.append(window.jQuery('<span class="klasifikasi-selected-code"></span>').text(kode));
                if (nama) {
                    $selected.append(window.jQuery('<span class="klasifikasi-selected-name"></span>').text(' — ' + nama));
                }

                return $selected;
            }
        });
    });

    var form = root.closest('form');
    if (form) {
        form.addEventListener('submit', function (event) {
            syncHiddenFromActive();

            if (hiddenInput.value.trim() !== '') return;

            event.preventDefault();
            event.stopImmediatePropagation();

            if (mode === 'manual') {
                manualInput.focus();
            } else if (window.jQuery && window.jQuery(autoSelect).data('select2')) {
                window.jQuery(autoSelect).select2('open');
                setTimeout(function () {
                    var searchField = document.querySelector('.klasifikasi-dropdown .select2-search__field');
                    if (searchField) searchField.focus();
                }, 30);
            } else {
                autoSelect.focus();
            }
        }, true);
    }

    applyMode(mode);
})();
</script>
