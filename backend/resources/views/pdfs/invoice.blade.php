<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Facture {{ $order->reference }}</title>
    <style>
        /* Add your CSS styles here */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .info {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        .total {
            text-align: right;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $restaurant['name'] }}</h1>
        <p>{{ $restaurant['address'] }}</p>
        <p>Tel: {{ $restaurant['phone'] }}</p>
    </div>

    <div class="info">
        <h2>Facture {{ $order->reference }}</h2>
        <p>Date: {{ $order->created_at->format('d/m/Y H:i') }}</p>
        <p>Client: {{ $order->customer_name ?? 'N/A' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ number_format($item->price, 2) }} MAD</td>
                <td>{{ number_format($item->quantity * $item->price, 2) }} MAD</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        <p>Total: {{ number_format($order->total_amount, 2) }} MAD</p>
    </div>
</body>
</html>