<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #111827;
            font-size: 12px;
        }

        h1 {
            font-size: 20px;
            margin-bottom: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        th,
        td {
            border: 1px solid #d1d5db;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #f3f4f6;
        }

        .summary {
            margin-top: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Laporan Penjualan</h1>
    <div>Periode: {{ $from ?: '-' }} sampai {{ $to ?: '-' }}</div>
    <div class="summary">Total: Rp {{ number_format($total, 0, ',', '.') }}</div>

    <table>
        <thead>
            <tr>
                <th>Nomor</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($sales as $sale)
                <tr>
                    <td>{{ $sale->sale_number }}</td>
                    <td>{{ $sale->sale_date?->format('Y-m-d') }}</td>
                    <td>{{ $sale->user?->name ?: '-' }}</td>
                    <td>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Tidak ada data penjualan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
