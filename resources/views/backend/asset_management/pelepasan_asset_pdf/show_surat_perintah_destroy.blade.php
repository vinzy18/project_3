<!-- resources/views/backend/asset_management/pelepasan_asset_pdf/show_surat_perintah_sold.blade.php -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Perintah Pemusnahan Barang</title>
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
            margin: 1px auto;
            padding: 1px;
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

        .signature-section {
            margin-top: -30px;
            font-size: 15px;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .signature-section div {
            width: 48%;
            text-align: left;
            padding: 10px;
        }

        .signature-line {
            margin-top: 10px;
            border-top: 1px solid #000;
            width: 100%;
            height: 1px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="title">SURAT PERINTAH</div>
        <div class="subtitle">PEMUSNAHAN BARANG</div>
        <div class="number">Nomor: {{ $surat_perintah_number }}</div>
        <div style="border-top: 1px solid #000; margin: 10px 19;"></div>

        <div class="content">
            <p>Yang bertandatangan di bawah ini :</p>
            <table style="width:100%;">
                <tr>
                    <td style="width: 20%;">Nama</td>
                    <td style="width: 2%;">:</td>
                    <td style="width: 78%; border-bottom: 1px solid #000; padding-bottom: 5px;">
                        {{ $financial_control->nama_karyawan }}
                    </td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td style="border-bottom: 1px solid #000;">
                        {{ $financial_control->position }}
                    </td>
                </tr>
            </table>
            <p>Memberikan perintah untuk melaksanakan pemusnahan barang milik PT Kartika Bina Medikatama kepada sesuai dengan pertimbangan dan persetujuan Direksi, kepada:</p>
            <table style="width:100%;">
                <tr>
                    <td style="width: 20%;">Nama</td>
                    <td style="width: 2%;">:</td>
                    <td style="width: 78%; border-bottom: 1px solid #000;">
                        {{ $disposal_detail->nama_karyawan }}
                    </td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td style="border-bottom: 1px solid #000;">
                        {{ $disposal_detail->position }}
                    </td>
                </tr>
            </table>
            <p>Untuk melaksanakan pemusnahan barang sebagaimana terlampir bersama surat ini, adapun pelaksanaan pemusnahan barang selambat-lambatnya pada tanggal: {{$one_more_later}}</p>
            <br>
            </br>
            <p>Jakarta, {{ date('d F Y') }}</p>
        </div>
        <div class="signature-section">
            <div style="width: 100%;">
                <p>Yang Memberikan Perintah,</p>
                <br>
                </br>
                <br>
                </br>
                <p>Nama: {{ $financial_control->nama_karyawan }}<br>
                    Jabatan: {{ $financial_control->position }}</p>
            </div>
            <div style="width: 80%; text-align: right; margin-top: -250px; margin-left: 100px;">
                <p>Yang Menerima Perintah,</p>
                <br>
                </br>
                <br>
                </br>
                <p>Nama: {{ $disposal_detail->nama_karyawan }}<br>
                    Jabatan: {{ $disposal_detail->position }}</p>
            </div>
        </div>
    </div>
</body>

</html>