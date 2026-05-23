<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
</head>
<body>
    <h3>RENTAL KU - LAPORAN KEUANGAN & LABA RUGI</h3>
    <p>Periode Laporan: {{ $startDate->format('d M Y') }} s/d {{ $endDate->format('d M Y') }}</p>

    <table border="1">
        <thead>
            <tr style="background-color: #f1f3f9;">
                <th colspan="2" style="font-weight: bold; text-align: center;">RINGKASAN OPERASIONAL KEUANGAN</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>TOTAL PEMASUKAN:</strong></td>
                <td style="color: green; font-weight: bold;">Rp {{ number_format($total_income, 2) }}</td>
            </tr>
            <tr>
                <td><strong>TOTAL BIAYA OPERASIONAL:</strong></td>
                <td style="color: red; font-weight: bold;">Rp {{ number_format($total_expenses, 2) }}</td>
            </tr>
            <tr>
                <td><strong>LABA BERSIH (P&L):</strong></td>
                <td style="color: blue; font-weight: bold;">Rp {{ number_format($net_profit, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <br><br>

    <h4>1. Rincian Pemasukan Harian</h4>
    <table border="1">
        <thead>
            <tr style="background-color: #e2f0d9;">
                <th>Tanggal Bayar</th>
                <th>Pemasukan Masuk</th>
            </tr>
        </thead>
        <tbody>
            @foreach($daily_revenues as $rev)
            <tr>
                <td>{{ $rev->payment_date ? $rev->payment_date->format('d-m-Y') : '' }}</td>
                <td>Rp {{ number_format($rev->total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <br><br>

    <h4>2. Rincian Pengeluaran Operasional</h4>
    <table border="1">
        <thead>
            <tr style="background-color: #fce4d6;">
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Keterangan Deskripsi</th>
                <th>Jumlah Pengeluaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $exp)
            <tr>
                <td>{{ $exp->date ? $exp->date->format('d-m-Y') : '' }}</td>
                <td>{{ strtoupper($exp->type) }}</td>
                <td>{{ $exp->description }}</td>
                <td>Rp {{ number_format($exp->amount, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
