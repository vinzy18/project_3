<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Acara Pemusnahan Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }
        .container {
            width: 100%;
            max-width: 700px;
            margin: auto;
            padding: 10px;
            border: none;
        }

        .title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-top: 20px;
        }

        .subtitle {
            text-align: center;
            font-size: 16px;
            color: blue;
            font-weight: bold;
            margin-top: -10px;
        }

        .number {
            text-align: center;
            font-size: 14px;
            margin-top: 10px;
        }

        .content {
            margin-top: 20px;
            font-size: 14px;
            margin-left: 10px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table,
        .table th,
        .table td {
            border: 1px solid black;
        }

        .table th,
        .table td {
            padding: 8px;
            text-align: center;
        }

        .signature-section {
            margin-top: 1px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .signature-section div {
            width: 48%;
            text-align: left;
        }
    </style>
</head>

<body>
    @foreach($disposal_detail as $detail)
    @if ($loop->first)
    <div class="container">
        <div class="title">BERITA ACARA</div>
        <div class="subtitle">PEMUSNAHAN BARANG</div>
        <div class="number">Nomor: {{ $berita_acara_number }}</div>

        <div style="border-top: 1px solid #000; margin: 10px 0;"></div>
        <p>Pada hari ini, tanggal {{ date('d F Y') }}, telah dilakukan pemusnahan barang milik PT Kartika Bina Medikatama sesuai dengan Surat Perintah Pemusnahan Barang Nomor : {{ $detail->surat_perintah_destroy_number }} tanggal {{ date('d F Y', strtotime($detail->surat_perintah_pemusnahan_released)) }}, dengan perincian sebagai berikut:</p>
    </div>
    @endif
    @endforeach

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Satuan</th>
                <th>Total</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php
            $i = 1; // Initialize the counter
            $total = 0; // Initialize total variable
            @endphp

            @foreach($disposal_detail as $detail)
            <tr>
                <td>{{ $i++ }}</td> <!-- Displaying row number -->
                <td>{{ $detail->fix_asset_name }}</td> <!-- Dynamic 'jenis' value -->
                <td>1</td> <!-- Dynamic 'jumlah' value -->
                <td>unit</td> <!-- Dynamic 'satuan' value -->
                <td>{{ number_format($detail->book_value, 0, ',', '.') }}</td> <!-- Dynamic formatted 'total' value -->
                <td>{{ $detail->asset_condition . " - " .  $detail->fix_asset_number }}</td> <!-- Dynamic 'keterangan' value -->

                @php
                $total += $detail->book_value; // Add book_value to total
                @endphp
            </tr>
            @endforeach

            <tr>
                <td colspan="4" style="text-align: right;">Total</td>
                <td>Rp {{ number_format($total, 0, ',', '.') }}</td> <!-- Display the formatted total amount -->
                <td></td>
            </tr>
        </tbody>
    </table>

    <p>Demikian Berita Acara ini dibuat, sebagai dokumen pernyataan pelaksanaan Pemusnahan Barang milik PT Kartika Bina Medikatama.</p>

    <div class="signature-section">
        <div>
            <p>Pelaksana Pemusnahan</p>
            <br><br><br>
            @foreach($disposal_detail as $detail)
            @if ($loop->first)
            <p>Nama: {{ $detail->nama_karyawan }}<br>
                Jabatan: {{ $detail->position }}</p>
        </div>
        <div style="width: 78%; text-align: right;  margin-top: -200px; margin-left: 100px;">
            <p>Saksi - saksi</p>
            <br>
            <p>Nama: {{ $detail->nama_karyawan }}<br>
                Jabatan: {{ $detail->position }}</p>
        </div>
    </div>
    @endif
    @endforeach
    </div>
</body>

</html>
