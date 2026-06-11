<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Parkir - {{ $transaction->no_tiket }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .ticket {
            background-color: #fff;
            width: 300px;
            padding: 20px;
            border-radius: 10px;   
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border: 2px dashed #ccc;
            text-align: center;
        }
        .ticket-header {
            border-bottom: 2px dashed #ccc;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .ticket-header h2 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .ticket-header p {
            margin: 5px 0 0;
            font-size: 12px;
            color: #666;
        }
        .ticket-body {
            text-align: left;
            margin-bottom: 20px;
        }
        .ticket-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .ticket-row strong {
            font-weight: bold;
        }
        .barcode {
            margin: 15px 0;
            font-size: 24px;
            letter-spacing: 2px;
        }
        .ticket-footer {
            border-top: 2px dashed #ccc;
            padding-top: 10px;
            font-size: 11px;
            color: #666;
        }
        @media print {
            body {
                background-color: #fff;
                align-items: flex-start;
            }
            .ticket {
                box-shadow: none;
                border: none;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="ticket">
        <div class="ticket-header">
            <h2>PARKING SIJA</h2>
            <p>{{ $transaction->location->location_name }}</p>
        </div>
        
        <div class="ticket-body">
            <div class="ticket-row">
                <span>No. Tiket:</span>
                <strong>{{ $transaction->no_tiket }}</strong>
            </div>
            <div class="ticket-row">
                <span>Kendaraan:</span>
                <strong>{{ strtoupper($transaction->vehicleType->jenis) }}</strong>
            </div>
            <div class="ticket-row">
                <span>Waktu Masuk:</span>
                <strong>{{ $transaction->masuk->format('d/m/Y H:i') }}</strong>
            </div>
        </div>

        <div class="barcode">
            || ||| || ||| || ||
        </div>

        <div class="ticket-footer">
            <p>Simpan tiket ini baik-baik.<br>Kerusakan/kehilangan tiket adalah tanggung jawab pemilik kendaraan.</p>
        </div>
    </div>
</body>
</html>
