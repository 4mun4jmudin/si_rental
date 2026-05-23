@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-money-check-alt text-primary"></i> Laporan Keuangan & Laba Rugi</h1>
        <div>
            <a href="{{ route('admin.reports.financial.pdf', ['start_date' => request('start_date'), 'end_date' => request('end_date')]) }}" target="_blank" class="btn btn-danger btn-sm shadow-sm">
                <i class="fas fa-file-pdf"></i> Ekspor PDF
            </a>
            <a href="{{ route('admin.reports.financial.excel', ['start_date' => request('start_date'), 'end_date' => request('end_date')]) }}" class="btn btn-success btn-sm shadow-sm ml-1">
                <i class="fas fa-file-excel"></i> Ekspor Excel
            </a>
            <a href="{{ route('admin.reports.rental') }}" class="btn btn-info btn-sm shadow-sm ml-1">
                <i class="fas fa-car"></i> Laporan Rental
            </a>
        </div>
    </div>

    <!-- Filter Periode -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="{{ route('admin.reports.financial') }}" method="GET" class="row align-items-center">
                <div class="col-md-4 mb-2">
                    <label class="font-weight-bold text-muted text-xs">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-4 mb-2">
                    <label class="font-weight-bold text-muted text-xs">Hingga Tanggal</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-4 mb-2 pt-4">
                    <button type="submit" class="btn btn-primary btn-block">Tampilkan Laporan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 3 Box Keuangan Utama -->
    <div class="row">
        <!-- Pemasukan -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow-sm h-100 py-2 bg-white">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Pemasukan</div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($total_income, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-wallet fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pengeluaran -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow-sm h-100 py-2 bg-white">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Biaya Operasional</div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($total_expenses, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-invoice-dollar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laba Rugi Bersih -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow-sm h-100 py-2 bg-white">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Laba Bersih (P&L)</div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($net_profit, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calculator fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Kendaraan Paling Untung -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-arrow-up"></i> Top 5 Kendaraan Paling Menguntungkan</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-items-center mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Mobil</th>
                                    <th>Sewa Selesai</th>
                                    <th>Pemasukan</th>
                                    <th>Servis</th>
                                    <th>Profit Bersih</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($profitable_cars as $car)
                                <tr>
                                    <td><strong>{{ $car->nama_mobil }}</strong> <br><span class="badge badge-dark text-xs">{{ $car->plat_nomor }}</span></td>
                                    <td><span class="badge badge-secondary">{{ $car->total_rented }} Kali</span></td>
                                    <td>Rp {{ number_format($car->total_revenue, 0) }}</td>
                                    <td class="text-danger">Rp {{ number_format($car->total_service_cost, 0) }}</td>
                                    <td class="text-success font-weight-bold">Rp {{ number_format($car->net_car_profit, 0) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada data profit kendaraan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kendaraan Paling Rugi -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-danger"><i class="fas fa-arrow-down"></i> Top 5 Kendaraan Paling Boros / Kurang Untung</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-items-center mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Mobil</th>
                                    <th>Sewa Selesai</th>
                                    <th>Pemasukan</th>
                                    <th>Servis</th>
                                    <th>Profit Bersih</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($costly_cars as $car)
                                <tr>
                                    <td><strong>{{ $car->nama_mobil }}</strong> <br><span class="badge badge-dark text-xs">{{ $car->plat_nomor }}</span></td>
                                    <td><span class="badge badge-secondary">{{ $car->total_rented }} Kali</span></td>
                                    <td>Rp {{ number_format($car->total_revenue, 0) }}</td>
                                    <td class="text-danger">Rp {{ number_format($car->total_service_cost, 0) }}</td>
                                    <td class="text-primary font-weight-bold">Rp {{ number_format($car->net_car_profit, 0) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada data pengeluaran kendaraan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pendapatan Harian & Kategori Pengeluaran -->
    <div class="row">
        <!-- Rincian Pemasukan Harian -->
        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-calendar-day"></i> Rincian Pemasukan Harian</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-items-center mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jumlah Transaksi Masuk</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($daily_revenues as $rev)
                                <tr>
                                    <td>{{ $rev->payment_date ? $rev->payment_date->format('d M Y') : '' }}</td>
                                    <td><strong class="text-success">Rp {{ number_format($rev->total, 2) }}</strong></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-4">Tidak ada pemasukan tercatat untuk periode ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rincian Kategori Pengeluaran -->
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-danger"><i class="fas fa-pie-chart"></i> Rincian Pengeluaran Per Kategori</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-items-center mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kategori Operasional</th>
                                    <th>Jumlah Pengeluaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($expense_categories as $cat)
                                <tr>
                                    <td><span class="badge badge-secondary p-2">{{ strtoupper($cat->type) }}</span></td>
                                    <td><strong class="text-danger">Rp {{ number_format($cat->total, 2) }}</strong></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-4">Tidak ada pengeluaran operasional tercatat dalam periode ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
