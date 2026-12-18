<!DOCTYPE html>
<html>

<head>
    <title>Cetak SPPD</title>
    <style>
        /* Reset CSS Sederhana */
        body {
            font-family: "Times New Roman", serif;
            font-size: 11pt;
            margin: 0;
            padding: 0;
        }

        /* Layout Halaman */
        .page-break {
            page-break-after: always;
        }

        .container {
            width: 100%;
            padding: 20px 10px;
        }

        /* Margin kiri-kanan */

        /* KOP SURAT */
        .kop-table {
            width: 100%;
            border-bottom: 3px double #000;
            margin-bottom: 15px;
        }

        .kop-logo {
            width: 80px;
            height: auto;
        }

        .kop-pemda {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
        }

        .kop-lembaga {
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
        }

        .kop-alamat {
            font-size: 10pt;
            text-align: center;
            font-style: italic;
        }

        /* Tabel Data */
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table-data td {
            vertical-align: top;
            padding: 4px;
        }

        .table-border {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border: 1px solid #000;
        }

        .table-border th,
        .table-border td {
            border: 1px solid #000;
            padding: 5px;
            vertical-align: top;
        }

        /* Laporan Perjalanan Dinas: hanya garis horizontal putus-putus */
        .table-laporan {
            border: none;
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
        }

        .table-laporan td {
            border: none;
            border-bottom: 1px dashed #000;
        }

        .table-laporan tr:last-child td {
            border-bottom: none;
        }

        .tabel-noborder th,
        .tabel-noborder td {
            border: none;
            padding: 0px;
            margin-top: 0px;
        }

        /* Text Styles */
        .text-center {
            text-align: center;
        }

        .text-left-special {
            text-align: left;
            margin-left: 58%;
        }

        .text-right {
            text-align: right;
        }

        .text-bold {
            font-weight: bold;
        }

        .text-underline {
            text-decoration: underline;
        }

        .judul-surat {
            font-size: 14pt;
            font-weight: bold;
            text-align: center;
            text-decoration: underline;
            margin-top: 10px;
        }

        ol.list-pegawai {
            margin: 0;
            padding-left: 15px;
        }

        ol.list-pegawai li {
            margin-bottom: 5px;
        }

        .nomor-surat {
            text-align: center;
            font-size: 11pt;
            margin-bottom: 20px;
        }

        /* Tanda Tangan */
        .ttd-wrapper {
            width: 100%;
            margin-top: 30px;
        }

        .ttd-box {
            width: 40%;
            float: right;
            text-align: left;
        }
    </style>
</head>

<body>

    {{-- ============================================= --}}
    {{-- HALAMAN 1: SURAT TUGAS (1 halaman untuk semua pegawai) --}}
    {{-- ============================================= --}}
    <div class="container page-break">
        <table class="kop-table">
            <tr>
                <td width="15%" align="center">
                    @if($logo_base64)
                        <img src="{{ $logo_base64 }}" class="kop-logo" alt="Logo">
                    @endif
                </td>
                <td align="center">
                    <div class="kop-pemda">{{ $pemda->nama_pemda }}</div>
                    <div class="kop-lembaga">{{ $lembaga->nama_lembaga }}</div>
                    <div class="kop-alamat">{{ $lembaga->alamat_lembaga }}</div>
                </td>
            </tr>
        </table>

        <div class="judul-surat">SURAT TUGAS</div>
        <div class="nomor-surat">Nomor: {{ $sppd->nomor_surat }}</div>

        <table class="table-data">
            <tr>
                <td width="100px">Dasar</td>
                <td width="10px">:</td>
                <td>
                    <table class="tabel-noborder">
                        @php
                            $defaultDasar = $defaultDasar ?? ($lembaga->dasar_hukum ?? []);
                        @endphp

                        @foreach($defaultDasar as $index => $dasar)
                            <tr>
                                <td width="20" style="vertical-align: top;">{{ $loop->iteration }}.</td>
                                <td style="vertical-align: top; text-align: justify;">{{ $dasar }}</td>
                            </tr>
                        @endforeach

                        <tr>
                            <td width="20" style="vertical-align: top;">{{ count($defaultDasar) + 1 }}.</td>
                            <td style="vertical-align: top; text-align: justify;">{{ $sppd->dasar_surat }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <div class="text-center text-bold" style="margin: 20px 0;">MEMERINTAHKAN</div>

        <table class="table-data">
            <tr>
                <td width="100px" valign="top">Kepada</td>
                <td width="10px" valign="top">:</td>
                <td>
                    <table width="100%" cellspacing="0" cellpadding="0">
                        @foreach($sppd->pegawais as $index => $pgw)
                            <tr>
                                <td width="10" valign="bottom">{{ $index + 1 }}.</td>
                                <td>
                                    <table class="tabel-noborder">
                                        <tr>
                                            <td>Nama</td>
                                            <td>:</td>
                                            <td><strong>{{ $pgw->nama_pegawai }}</strong></td>
                                        </tr>
                                        <tr>
                                            <td>NIP</td>
                                            <td>:</td>
                                            <td>{{ ($pgw->nip === null || $pgw->nip === '' || $pgw->nip === 0 || $pgw->nip === '0') ? '-' : $pgw->nip }}</td>
                                        </tr>
                                        <tr>
                                            <td>Pangkat/Golongan</td>
                                            <td>:</td>
                                            <td>{{ $pgw->pangkat->nama_pangkat ?? '-' }} / {{ $pgw->golongan->nama_golongan ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td>Jabatan</td>
                                            <td>:</td>
                                            <td>{{ $pgw->jabatan->nama_jabatan ?? '-' }}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </td>
            </tr>
            <tr>
                <td valign="top">Untuk</td>
                <td valign="top">:</td>
                <td style="text-align: justify;">
                    {{ $sppd->maksud_tujuan }} pada hari {{ $sppd->hari_pelaksanaan ?? '-' }} tanggal
                    {{ \Carbon\Carbon::parse($sppd->tanggal_berangkat)->translatedFormat('d F Y') }} ke
                    {{ $sppd->tempat_tujuan }}
                    pukul {{ $sppd->waktu_pelaksanaan ?? '08.00 WIB s.d Selesai' }}
                </td>
            </tr>
        </table>

        <div style="margin-top: 20px; text-align: justify;">
            Demikian Surat Perintah Tugas ini dibuat untuk dilaksanakan dengan sebaik-baiknya dan setelah melaksanakan
            tugas segera melaporkan hasilnya.
        </div>

        <div class="ttd-wrapper">
            <div class="ttd-box">
                Dikeluarkan di: {{ $sppd->tempat_terbit }}<br>
                Pada Tanggal: {{ \Carbon\Carbon::parse($sppd->tanggal_surat)->translatedFormat('d F Y') }}<br>
                <br>
                {{ $pejabat }}
                @if($lembaga->lokasi_lembaga)
                    <br>{{ $lembaga->lokasi_lembaga }}
                @endif
                @if($jabatan_kepegawaian_pejabat !== '')
                    <br>{{ $jabatan_kepegawaian_pejabat }}
                @endif
                <br><br><br><br>
                <strong class="text-underline">{{ $sppd->pejabat_penerbit }}</strong><br>
                {{ $pangkat_pejabat }}<br>
                NIP. {{ $nip_pejabat }}
            </div>
            <div style="clear: both;"></div>
        </div>
    </div>

    {{-- ============================================= --}}
    {{-- HALAMAN 2: SPPD Bagian 1 (per pegawai) --}}
    {{-- ============================================= --}}
    @foreach($sppd->pegawais as $pgw)
        <div class="container page-break">
            <table class="kop-table">
                <tr>
                    <td width="15%" align="center">
                        @if($logo_base64)
                            <img src="{{ $logo_base64 }}" class="kop-logo" alt="Logo">
                        @endif
                    </td>
                    <td align="center">
                        <div class="kop-pemda">{{ $pemda->nama_pemda }}</div>
                        <div class="kop-lembaga">{{ $lembaga->nama_lembaga }}</div>
                        <div class="kop-alamat">{{ $lembaga->alamat_lembaga }}</div>
                    </td>
                </tr>
            </table>

            <div class="text-left-special" style="font-size: 10pt;">
                <table class="tabel-noborder">
                    <tr>
                        <td>Lembar ke<br>Kode No<br>Nomor</td>
                        <td>:<br>:<br>:</td>
                        <td>1<br>..........<br>{{ $sppd->nomor_surat }}</td>
                    </tr>
                </table>
            </div>

            <!--div class="judul-surat">SURAT PERINTAH PERJALANAN DINAS (SPPD)</div-->
            <br>

            <table class="table-border">
                <tr>
                    <td width="5%" align="center">1</td>
                    <td width="40%">Pengguna Anggaran</td>
                    <td>{{$sppd->pejabat_penerbit}}</td>
                </tr>
                <tr>
                    <td align="center">2</td>
                    <td>Nama Pegawai yang melaksanakan perjalanan dinas <br> NIP</td>
                    <td>
                        <table class="tabel-noborder" width="100%" cellspacing="0" cellpadding="0">
                            <tr>
                                <td>{{ $pgw->nama_pegawai }}</td>
                            </tr>
                            <tr>
                                <td><br>{{ ($pgw->nip === null || $pgw->nip === '' || $pgw->nip === 0 || $pgw->nip === '0') ? '-' : $pgw->nip }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td align="center">3</td>
                    <td>
                        a. Pangkat dan Golongan<br>
                        b. Jabatan / Instansi<br>
                        c. Tingkat Biaya Perjalanan Dinas
                    </td>
                    <td>
                        a. {{ $pgw->pangkat->nama_pangkat ?? '-' }} / {{ $pgw->golongan->nama_golongan ?? '-' }}<br>
                        b. {{ $pgw->jabatan->nama_jabatan ?? '-' }}<br>
                        c. -
                    </td>
                </tr>
                <tr>
                    <td align="center">4</td>
                    <td>Maksud Perjalanan Dinas</td>
                    <td>{{ $sppd->maksud_tujuan }}</td>
                </tr>
                <tr>
                    <td align="center">5</td>
                    <td>Alat angkutan yang dipergunakan</td>
                    <td>{{ $sppd->jenis_kendaraan }}</td>
                </tr>
                <tr>
                    <td align="center">6</td>
                    <td>
                        a. Tempat Berangkat<br>
                        b. Tempat Tujuan
                    </td>
                    <td>
                        a. {{ $sppd->asal_keberangkatan }}<br>
                        b. {{ $sppd->tempat_tujuan }}
                    </td>
                </tr>
                <tr>
                    <td align="center">7</td>
                    <td>
                        a. Lamanya Perjalanan Dinas<br>
                        b. Tanggal Berangkat<br>
                        c. Tanggal Kembali
                    </td>
                    <td>
                        a. {{ $sppd->lama_hari }} hari<br>
                        b. {{ \Carbon\Carbon::parse($sppd->tanggal_berangkat)->translatedFormat('d F Y') }}<br>
                        c. {{ \Carbon\Carbon::parse($sppd->tanggal_kembali)->translatedFormat('d F Y') }}
                    </td>
                </tr>
                <tr>
                    <td align="center">8</td>
                    <td>Pengikut: Nama</td>
                    <td align="center">Tanggal Lahir | Keterangan</td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        1.<br>
                        2.
                    </td>
                    <td align="center">
                        |<br>|<br>|
                    </td>
                </tr>
                <tr>
                    <td align="center">9</td>
                    <td>
                        Pembebanan Anggaran<br>
                        a. Instansi<br>
                        b. Kode Rekening / Akun
                    </td>
                    <td>
                        <br>
                        a. {{ $lembaga->nama_lembaga }}<br>
                        b. {{ $sppd->kode_rekening ?? '-' }}
                    </td>
                </tr>
                <tr>
                    <td align="center">10</td>
                    <td>Keterangan Lain-lain</td>
                    <td>{{ $sppd->keterangan }}</td>
                </tr>
            </table>
            <div class="ttd-wrapper">
                <div class="ttd-box">
                    <table>
                        <tr>
                            <td width="20%">Dikeluarkan di</td>
                            <td width="10%">:</td>
                            <td width="70%">{{ $sppd->tempat_terbit }}</td>
                        </tr>
                        <tr>
                            <td width="20%">Pada tanggal</td>
                            <td width="10%">:</td>
                            <td width="70%">{{ \Carbon\Carbon::parse($sppd->tanggal_surat)->translatedFormat('d F Y') }}</td>
                        </tr>
                    </table>
                    <br>
                    <p>{{ $pejabat }}
                        @if($lembaga->lokasi_lembaga)
                            <br/>{{ $lembaga->lokasi_lembaga }}
                        @endif
                        @if($jabatan_kepegawaian_pejabat !== '')
                            <br/>{{ $jabatan_kepegawaian_pejabat }}
                        @endif
                        <br/><!--{{ $lembaga->nama_lembaga }}-->
                    </p>
                    <br><br><br><br>
                    <strong class="text-underline">{{ $sppd->pejabat_penerbit }}</strong><br>
                    {{ $pangkat_pejabat }}<br>
                    NIP. {{ $nip_pejabat }}
                </div>
                <div style="clear: both;"></div>
            </div>
        </div>
    @endforeach

    {{-- ============================================= --}}
    {{-- HALAMAN 3: SPPD Bagian 2 (per pegawai) --}}
    {{-- ============================================= --}}
    @foreach($sppd->pegawais as $pgw)
        <div class="container page-break">
            <table class="table-border">
                <tr>
                    <td width="50%"></td>
                    <td width="50%">
                        <table class="tabel-noborder" width="100%" style="font-size: 12px;">
                            <tr>
                                <td width="110" style="vertical-align: top;">Berangkat dari <br>(Tempat Kedudukan)</td>
                                <td width="10" style="vertical-align: top;">:</td>
                                <td style="vertical-align: top; text-align: left;">{{ $sppd->asal_keberangkatan }}</td>
                            </tr>
                            <tr>
                                <td style="vertical-align: top;">Pada Tanggal</td>
                                <td style="vertical-align: top;">:</td>
                                <td style="vertical-align: top; text-align: left;">{{ \Carbon\Carbon::parse($sppd->tanggal_berangkat)->translatedFormat('d F Y') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" style="vertical-align: top; text-align: left;">{{ $pejabat }}
                                    @if($lembaga->lokasi_lembaga)
                                        <br>{{ $lembaga->lokasi_lembaga }}
                                    @endif
                                    <br><br><br><strong
                                        class="text-underline">{{ $sppd->pejabat_penerbit }}</strong><br>
                                    {{ $pangkat_pejabat }}<br>
                                    NIP. {{ $nip_pejabat }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table class="tabel-noborder" style="font-size: 12px;">
                            <tr>
                                <td>II.</td>
                                <td>Tiba di</td>
                                <td>:</td>
                                <td>{{ $sppd->tempat_tujuan }}</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>Pada Tanggal</td>
                                <td>:</td>
                                <td>{{ \Carbon\Carbon::parse($sppd->tanggal_berangkat)->translatedFormat('d F Y') }}</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>Kepala<br><br><br><br>(.......................................)<br>NIP.</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                        </table>
                    </td>
                    <td>
                        <table class="tabel-noborder" style="font-size: 12px;">
                            <tr>
                                <td>Berangkat Dari</td>
                                <td>:</td>
                                <td>{{ $sppd->tempat_tujuan }}</td>
                            </tr>
                            <tr>
                                <td>Ke</td>
                                <td>:</td>
                                <td>{{ $lembaga->nama_lembaga }}</td>
                            </tr>
                            <tr>
                                <td>Pada Tanggal</td>
                                <td>:</td>
                                <td>{{ \Carbon\Carbon::parse($sppd->tanggal_kembali)->translatedFormat('d F Y') }}</td>
                            </tr>
                            <tr>
                                <td>Kepala<br><br><br>(.......................................)<br>NIP.</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table class="tabel-noborder" style="font-size: 12px;">
                            <tr>
                                <td>III.</td>
                                <td>Tiba di</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>Pada Tanggal</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>Kepala<br><br><br><br>(.......................................)<br>NIP.</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                        </table>
                    </td>
                    <td>
                        <table class="tabel-noborder" style="font-size: 12px;">
                            <tr>
                                <td>Berangkat Dari</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Ke</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Pada Tanggal</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Kepala<br><br><br>(.......................................)<br>NIP.</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table class="tabel-noborder" style="font-size: 12px;">
                            <tr>
                                <td>IV.</td>
                                <td>Tiba di</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>Pada Tanggal</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>Kepala<br><br><br><br>(.......................................)<br>NIP.</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                        </table>
                    </td>
                    <td>
                        <table class="tabel-noborder" style="font-size: 12px;">
                            <tr>
                                <td>Berangkat Dari</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Ke</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Pada Tanggal</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Kepala<br><br><br>(.......................................)<br>NIP.</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table class="tabel-noborder" style="font-size: 12px;">
                            <tr>
                                <td>V.</td>
                                <td>Tiba di</td>
                                <td>:</td>
                                <td>{{ $lembaga->nama_lembaga }}</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>Pada Tanggal</td>
                                <td>:</td>
                                <td>{{ \Carbon\Carbon::parse($sppd->tanggal_kembali)->translatedFormat('d F Y') }}</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>{{ $pejabat }}
                                    @if($lembaga->lokasi_lembaga)
                                        <br>{{ $lembaga->lokasi_lembaga }}
                                    @endif
                                </td>
                                <td></td>
                                <td><br><br><br><br></td>
                            </tr>
                            <tr>
                                <td colspan="4" style="padding-left: 15px;"><strong
                                        class="text-underline">{{ $sppd->pejabat_penerbit }}</strong><br>
                                    {{ $pangkat_pejabat }}<br>
                                    NIP. {{ $nip_pejabat }}
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td>
                        <table class="tabel-noborder" style="text-align: justify;">
                            <tr>
                                <td>
                                    Telah diperiksa dengan keterangan bahwa perjalanan tersebut diatas benar-benar dilakukan
                                    atas perintahnya dan semata-mata untuk kepentingan jabatan dalam waktu yang
                                    sesingkat-singkatnya.
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <strong>V. CATATAN LAIN-LAIN</strong><br>
                        <br>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"style="text-align: justify;">
                        <strong>VI. PERHATIAN</strong><br>
                        Pejabat yang berwenang menerbitkan SPPD, pegawai yang melakukan perjalanan dinas, para pejabat yang
                        mengesahkan tanggal berangkat/tiba, serta Bendaharawan bertanggung jawab berdasarkan
                        peraturan-peraturan Keuangan Negara apabila Negara mendapat rugi akibat kesalahan, kealpaannya. (angka 8 lampiran Surat Menteri Keuangan Tanggal 30-4-1974. Nomor:B.296/I/4/74)
                    </td>
                </tr>
            </table>

            <div class="ttd-wrapper">
                <div class="ttd-box">
                    {{ $pejabat }}
                    @if($lembaga->lokasi_lembaga)
                        <br>{{ $lembaga->lokasi_lembaga }}
                    @endif
                    <br><br><br>
                    <strong class="text-underline">{{ $sppd->pejabat_penerbit }}</strong><br>
                    {{ $pangkat_pejabat }}<br>
                    NIP. {{ $nip_pejabat }}
                </div>
                <div style="clear: both;"></div>
            </div>
        </div>
    @endforeach

    {{-- ============================================= --}}
    {{-- HALAMAN 4: LAPORAN PERJALANAN DINAS (per pegawai) --}}
    {{-- ============================================= --}}
    @foreach($sppd->pegawais as $index => $pgw)
        <div class="container{{ !$loop->last ? ' page-break' : '' }}">
            <div class="judul-surat">LAPORAN PERJALANAN DINAS</div>
            <br>

            <table class="table-border table-laporan">
                <tr>
                    <td width="5%" align="center">1</td>
                    <td width="30%">Dasar</td>
                    <td>{{ $sppd->dasar_surat }}</td>
                </tr>
                <tr>
                    <td align="center">2</td>
                    <td>Maksud / Tujuan</td>
                    <td>{{ $sppd->maksud_tujuan }}</td>
                </tr>
                <tr>
                    <td align="center">3</td>
                    <td>Waktu Pelaksanaan</td>
                    <td>{{ \Carbon\Carbon::parse($sppd->tanggal_berangkat)->translatedFormat('l, d F Y') }}</td>
                </tr>
                <tr>
                    <td align="center">4</td>
                    <td>Nama Petugas</td>
                    <td></td>
                </tr>
                <tr>
                    <td align="center">5</td>
                    <td>Tempat Pelaksanaan</td>
                    <td>{{ $sppd->tempat_tujuan }}</td>
                </tr>
                <tr>
                    <td align="center">6</td>
                    <td>Hadir Dalam Pertemuan</td>
                    <td>
                    </td>
                </tr>
                <tr>
                    <td align="center">7</td>
                    <td>Petunjuk / Arahan yang diberikan</td>
                    <td height="50px"></td>
                </tr>
                <tr>
                    <td align="center">8</td>
                    <td>Masalah / Temuan</td>
                    <td height="50px"></td>
                </tr>
                <tr>
                    <td align="center">9</td>
                    <td>Saran / Tindakan</td>
                    <td height="50px"></td>
                </tr>
                <tr>
                    <td align="center">10</td>
                    <td>Keterangan Lain-lain</td>
                    <td></td>
                </tr>
            </table>

            <div class="ttd-wrapper">
                <div class="ttd-box">
                    {{ $sppd->tempat_terbit }},
                    {{ \Carbon\Carbon::parse($sppd->tanggal_kembali)->translatedFormat('d F Y') }}<br>
                    Yang Melaporkan,
                    <br><br><br><br>
                    <div style="margin-bottom: 20px;">
                        <br><br>
                        <strong class="text-underline">{{ $pgw->nama_pegawai }}</strong><br>
                        NIP. {{ ($pgw->nip === null || $pgw->nip === '' || $pgw->nip === 0 || $pgw->nip === '0') ? '-' : $pgw->nip }}
                    </div>
                </div>
                <div style="clear: both;"></div>
            </div><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
            <div><p>Catatan:<br>Bila Petugas lebih dari satu orang, maka yang menandatangani laporan Perjalanan Dinas ini adalah petugas yang dianggap paling tanggung jawab</p></div>
        </div>
    @endforeach

</body>

</html>