<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - {{ $startDate->format('d M Y') }} s/d {{ $endDate->format('d M Y') }}</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: white;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        .header h2 {
            font-weight: 800;
            color: #4e73df;
            text-transform: uppercase;
        }
        .table thead th {
            background-color: #f1f3f9;
            color: #4e73df;
        }
        .total-box {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 30px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="no-print text-right mb-4">
        <button onclick="window.print()" class="btn btn-primary">Cetak Dokumen Laporan</button>
    </div>

    <div class="header">
        <h2>RENTAL KU - LAPORAN KEUANGAN</h2>
        <p class="text-muted">Periode Laporan: <strong>{{ $startDate->format('d F Y') }}</strong> s/d <strong>{{ $endDate->format('d F Y') }}</strong></p>
    </div>

    <div class="row mb-4">
        <div class="col-4">
            <div class="total-box text-center border">
                <span class="text-xs text-muted d-block font-weight-bold">TOTAL PEMASUKAN</span>
                <h4 class="font-weight-bold text-success mt-1">Rp {{ number_format($total_income, 2) }}</h4>
            </div>
        </div>
        <div class="col-4">
            <div class="total-box text-center border">
                <span class="text-xs text-muted d-block font-weight-bold">TOTAL OPERASIONAL</span>
                <h4 class="font-weight-bold text-danger mt-1">Rp {{ number_format($total_expenses, 2) }}</h4>
            </div>
        </div>
        <div class="col-4">
            <div class="total-box text-center border">
                <span class="text-xs text-muted d-block font-weight-bold">LABA BERSIH (P&L)</span>
                <h4 class="font-weight-bold text-primary mt-1">Rp {{ number_format($net_profit, 2) }}</h4>
            </div>
        </div>
    </div>

    <h5 class="font-weight-bold text-primary mb-3">1. Rincian Pemasukan Bulanan / Harian</h5>
    <table class="table table-bordered mb-5">
        <thead>
            <tr>
                <th>Tanggal Bayar</th>
                <th>Total Masuk</th>
            </tr>
        </thead>
        <tbody>
            @foreach($daily_revenues as $rev)
            <tr>
                <td>{{ $rev->payment_date ? $rev->payment_date->format('d M Y') : '' }}</td>
                <td class="text-success font-weight-bold">Rp {{ number_format($rev->total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h5 class="font-weight-bold text-danger mb-3">2. Rincian Biaya Operasional / Pengeluaran</h5>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th>Jumlah Pengeluaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $exp)
            <tr>
                <td>{{ $exp->date ? $exp->date->format('d M Y') : '' }}</td>
                <td><span class="badge badge-secondary">{{ strtoupper($exp->type) }}</span></td>
                <td>{{ $exp->description }}</td>
                <td class="text-danger font-weight-bold">Rp {{ number_format($exp->amount, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <hr class="mt-5">
    <div class="text-center text-xs text-muted">
        Laporan Keuangan Dicetak pada {{ now()->format('d M Y H:i') }} - **Rental KU**
    </div>
</body>
</html>
