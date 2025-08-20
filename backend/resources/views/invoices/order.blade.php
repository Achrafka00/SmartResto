<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .section {
            margin-bottom: 10px;
        }
        .label {
            font-weight: bold;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Facture de la commande #{{ $order->id }}</h1>
    </div>
    <div class="section">
        <span class="label">Client:</span> {{ $order->customer_name ?? 'N/A' }}
    </div>
    <div class="section">
        <span class="label">Total:</span> {{ number_format($order->total_amount, 2) }} MAD
    </div>
    <div class="section">
        <span class="label">Statut:</span> {{ ucfirst($order->status) }}
    </div>
    <div class="footer">
        Merci pour votre achat !
    </div>
</body>
</html>