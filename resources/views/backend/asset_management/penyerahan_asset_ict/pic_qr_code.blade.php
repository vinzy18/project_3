<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PIC QR Code for Asset Number {{ $assetNumber }}</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        margin: -38;
        margin-left: 0;
        padding: 0;
        width: 100%;
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        box-sizing: border-box;
    }

    .container {
        text-align: center;
    }

    .qr-code img {
        width: 130%;
        max-width: 130%;
        height: auto;
    }

    h1 {
        font-size: 8pt;
        margin: 10px 0 0 0;
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="qr-code">
            <img src="{{ $qrCode }}" alt="QR Code for Asset Number {{ $assetNumber }}" width="270px" />
        </div>
        <!-- <h1>{{ $assetNumber }}</h1> -->
    </div>
</body>

</html>
