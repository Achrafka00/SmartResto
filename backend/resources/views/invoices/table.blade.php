<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>QR Code - Table {{$tableNumber}}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 20px;
        }
        .qr-container {
            margin: 20px auto;
            max-width: 300px;
        }
        .table-number {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #333;
        }
        .instructions {
            font-size: 14px;
            color: #666;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="table-number">Table #{{$tableNumber}}</div>
    <div class="qr-container">
        <img src="data:image/png;base64,{{$qrCode}}" />
    </div>
    <div class="instructions">
        Scannez ce code avec votre smartphone pour accéder au menu
    </div>
</body>
</html>