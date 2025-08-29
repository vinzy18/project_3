<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>QR Code Label</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        text-align: center;
        margin-top: -35px;
        margin-bottom: -35px;
        margin-left: -35px;
        margin-right: -35px;
        padding: 0;
    }

    .label {
        margin-top: -10px;
        font-size: 12px;
    }
    </style>
</head>

<body>

    <div>
        {{-- Generate QR as inline base64 PNG --}}
        <div class="label" style="font-weight: bold; font-size: 10px; margin-top: -8px; margin-bottom: 10px">
            {{ $data['name'] }}</div>
        <img src="data:image/png;base64, {!! base64_encode(QrCode::format('svg')->size(77)->generate($data['label'])) !!} alt="
            QR Code" style="margin-top: 10px padding-bottom: -10px;" />
        <div class="label" style="font-weight: bold; font-size: 12px; margin-top: 10px; margin-bottom: 2px">
            {{ $data['label'] }}</div>
    </div>

</body>

</html>