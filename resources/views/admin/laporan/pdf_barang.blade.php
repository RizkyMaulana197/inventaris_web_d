
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Barang</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 20mm 20mm 20mm 20mm;
        }

        body {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            color: #000;
            margin: 0;
        }

        /* KOP PERUSAHAAN */
        .kop {
            text-align: center;
            padding-bottom: 10px;
            border-bottom: 3px double #000;
            margin-bottom: 25px;
        }

        .kop h2 {
            font-size: 18pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0 0 5px;
        }

        .kop p {
            font-size: 10pt;
            margin: 3px 0;
        }

        /* JUDUL */
        .judul {
            text-align: center;
            margin-bottom: 25px;
        }

        .judul h3 {
            font-size: 14pt;
            text-transform: uppercase;
            text-decoration: underline;
            margin: 0 0 6px;
        }

        .judul p {
            font-size: 11pt;
            margin: 0;
        }

        /* IDENTITAS LAPORAN */
        .informasi {
            margin-bottom: 15px;
        }

        .informasi table {
            border: none;
        }

        .informasi td {
            border: none;
            padding: 3px 0;
        }

        /* TABEL DATA */
        .tabel-data {
            width: 100%;
            border-collapse: collapse;
        }

        .tabel-data th,
        .tabel-data td {
            border: 1px solid #000;
            padding: 9px 8px;
        }

        .tabel-data th {
            text-align: center;
            font-weight: bold;
            background-color: #e8e8e8;
        }

        .center {
            text-align: center;
        }

        /* TOTAL */
        .total {
            margin-top: 12px;
            font-weight: bold;
        }

        /* TANDA TANGAN */
        .ttd {
            width: 100%;
            margin-top: 45px;
            border: none;
        }

        .ttd td {
            border: none;
            text-align: center;
            vertical-align: top;
            width: 50%;
        }

        .ttd .nama {
            padding-top: 65px;
            font-weight: bold;
            text-decoration: underline;
        }

        /* FOOTER */
        .footer {
            position: fixed;
            bottom: -10mm;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9pt;
            border-top: 1px solid #777;
            padding-top: 5px;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

    <!-- KOP PERUSAHAAN -->
    <div class="kop">
        <h2>PT RIZKY MAULANA</h2>
        <p>JORONG, BANJARMASIN - PELAIHARI</p>
    </div>

    <!-- JUDUL LAPORAN -->
    <div class="judul">
        <h3>LAPORAN DATA BARANG</h3>
        <p>DATA PERSEDIAAN BARANG</p>
    </div>

    <!-- INFORMASI LAPORAN -->
    <div class="informasi">
        <table>
            <tr>
                <td width="120">Tanggal Cetak</td>
                <td width="10">:</td>
                <td>{{ date('d-m-Y') }}</td>
            </tr>
            <tr>
                <td>Waktu Cetak</td>
                <td>:</td>
                <td>{{ date('H:i') }} WIB</td>
            </tr>
            <tr>
                <td>Periode Laporan</td>
                <td>:</td>
                <td>Seluruh Data Barang</td>
            </tr>
        </table>
    </div>

    <!-- TABEL BARANG -->
    <table class="tabel-data">
        <thead>
            <tr>
                <th width="8%">NO</th>
                <th width="22%">KODE BARANG</th>
                <th>NAMA BARANG</th>
                <th width="15%">STOK</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($data as $key => $item)
                <tr>
                    <td class="center">{{ $key + 1 }}</td>
                    <td class="center">{{ $item->kode }}</td>
                    <td>{{ $item->nama }}</td>
                    <td class="center">{{ $item->stok }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="center">
                        Data barang belum tersedia.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- TOTAL DATA -->
    <p class="total">
        Jumlah Jenis Barang : {{ $data->count() }} Barang
    </p>

    <!-- TANDA TANGAN -->
    <table class="ttd">
        <tr>
            <td></td>
            <td>
                Banjarmasin, {{ date('d-m-Y') }}
                <br><br>
                Mengetahui,<br>
                Pimpinan Perusahaan

                <div class="nama">
                    (........................................)
                </div>
            </td>
        </tr>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        PT RIZKY MAULANA | Dokumen Laporan Data Barang
    </div>

</body>
</html>
