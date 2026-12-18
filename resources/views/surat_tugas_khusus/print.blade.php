<!DOCTYPE html>
<html>

<head>
    <title>Cetak Surat Tugas Khusus</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 11pt;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            padding: 20px 10px 50px;
        }

        .kop-table {
            width: 100%;
            margin-bottom: 15px;
        }

        .kop-logo {
            width: 80px;
            height: auto;
            display: block;
            margin: 0 auto 6px auto;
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

        .kop-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 10px;
            color: #006994;
            text-align: center;
            padding: 6px 10px;
        }

        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table-data td {
            vertical-align: top;
            padding: 4px;
        }

        .tabel-noborder th,
        .tabel-noborder td {
            border: none;
            padding: 0px;
            margin-top: 0px;
        }

        .text-center {
            text-align: center;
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

        .nomor-surat {
            text-align: center;
            font-size: 11pt;
            margin-bottom: 20px;
        }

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

    <div class="container">
        <table class="kop-table">
            <tr>
                <td align="center">
                    @if($logo_base64)
                        <img src="{{ $logo_base64 }}" class="kop-logo" alt="Logo">
                    @endif
                    @if($kopKhusus)
                        <div class="kop-lembaga">{{ $kopKhusus->nama_lembaga }}</div>
                    @else
                        <div class="kop-pemda">{{ $pemda->nama_pemda ?? '' }}</div>
                        <div class="kop-lembaga">{{ $lembaga->nama_lembaga ?? '' }}</div>
                    @endif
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
                                            <td>
                                                @php
                                                    $nipPegawai = ($pgw->nip === null || $pgw->nip === '' || $pgw->nip === 0 || $pgw->nip === '0') ? '-' : $pgw->nip;
                                                @endphp
                                                {{ $nipPegawai }}
                                            </td>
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

    <div class="kop-footer">
        @if($kopKhusus)
            {!! nl2br(e($kopKhusus->alamat_lembaga)) !!}
        @else
            {{ $lembaga->alamat_lembaga ?? '' }}
        @endif
    </div>

</body>

</html>
