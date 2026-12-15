
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Barang</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #222;
            margin: 30px 40px;
        }

        .header {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0;
            font-size: 11px;
        }

        .judul {
            text-align: center;
            margin: 25px 0 20px;
        }

        .judul h3 {
            text-transform: uppercase;
            text-decoration: underline;
            margin-bottom: 5px;
        }

        .identitas {
            margin-bottom: 15px;
            line-height: 1.8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            border: 1px solid #000;
            padding: 9px;
        }

        table th {
            background-color: #eaeaea;
            text-align: center;
            font-weight: bold;
        }

        .center {
            text-align: center;
        }

        .total {
            margin-top: 12px;
            font-weight: bold;
        }

        .ttd {
            width: 100%;
            margin-top: 50px;
        }

        .ttd td {
            border: none;
            text-align: center;
            vertical-align: top;
        }

        .ttd .nama {
            padding-top: 65px;
            font-weight: bold;
            text-decoration: underline;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }

        @media print {
            body {
                margin: 15mm;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER PERUSAHAAN -->
    <div class="header">
        <h2>PT NAMA PERUSAHAAN</h2>
        <p>Alamat Perusahaan, Kota, Provinsi, Kode Pos</p>
        <p>Telepon: (000) 000000 | Email: perusahaan@email.com</p>
    </div>

    <!-- JUDUL LAPORAN -->
    <div class="judul">
        <h3>Laporan Data Barang</h3>
        <p>Periode: Seluruh Data Barang</p>
    </div>

    <!-- INFORMASI LAPORAN -->
    <div class="identitas">
        <table style="border: none; width: 100%;">
            <tr>
                <td style="border:none; width: 130px;">Tanggal Cetak</td>
                <td style="border:none;">: {{ date('d-m-Y') }}</td>
            </tr>
            <tr>
                <td style="border:none;">Waktu Cetak</td>
                <td style="border:none;">: {{ date('H:i:s') }}</td>
            </tr>
            <tr>
                <td style="border:none;">Jenis Laporan</td>
                <td style="border:none;">: Data Persediaan Barang</td>
            </tr>
        </table>
    </div>

    <!-- TABEL BARANG -->
    <table>
        <thead>
            <tr>
                <th width="8%">No</th>
                <th width="20%">Kode Barang</th>
                <th>Nama Barang</th>
                <th width="15%">Stok</th>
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
                        Tidak ada data barang.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- TOTAL DATA -->
    <p class="total">
        Jumlah Jenis Barang: {{ $data->count() }} Data
    </p>

    <!-- TANDA TANGAN -->
    <table class="ttd">
        <tr>
            <td width="50%"></td>
            <td>
                {{ config('app.city', 'Banjarmasin') }},
                {{ date('d F Y') }}
                <br>
                Mengetahui,<br>
                Kepala Bagian / Penanggung Jawab

                <div class="nama">
                    (................................)
                </div>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini dicetak melalui aplikasi pengelolaan inventaris barang.
    </div>

</body>
</html>
