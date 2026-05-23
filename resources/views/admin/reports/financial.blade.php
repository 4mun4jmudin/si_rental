@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4 pb-5">
    
    <!-- Header Section -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-4 gap-3">
        <div>
            <h1 class="h3 font-weight-bold mb-1" style="color: var(--text-main);"><i class="fas fa-money-check-alt text-primary mr-2"></i> Laporan Keuangan & Laba Rugi</h1>
            <p class="text-muted-custom mb-0" style="font-size: 0.9rem;">Analisis rinci pengeluaran operasional, profit bersih, dan tingkat pengembalian investasi (ROI) armada.</p>
        </div>
        <div class="d-inline-flex gap-2">
            <a href="{{ route('admin.reports.financial.pdf', ['start_date' => request('start_date'), 'end_date' => request('end_date')]) }}" target="_blank" class="btn btn-danger font-weight-bold shadow-sm">
                <i class="fas fa-file-pdf"></i> Ekspor PDF
            </a>
            <a href="{{ route('admin.reports.financial.excel', ['start_date' => request('start_date'), 'end_date' => request('end_date')]) }}" class="btn btn-success font-weight-bold shadow-sm ml-1">
                <i class="fas fa-file-excel"></i> Ekspor Excel
            </a>
            <a href="{{ route('admin.reports.rental') }}" class="btn btn-info font-weight-bold shadow-sm ml-1">
                <i class="fas fa-car"></i> Laporan Rental
            </a>
        </div>
    </div>

    <!-- Filter Periode -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.reports.financial') }}" method="GET" class="row align-items-end">
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <label class="text-muted-custom font-weight-bold text-xs uppercase" style="letter-spacing: 0.5px;">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-4 col-sm-6 mb-3 mb-md-0">
                    <label class="text-muted-custom font-weight-bold text-xs uppercase" style="letter-spacing: 0.5px;">Hingga Tanggal</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-4 col-sm-12">
                    <button type="submit" class="btn btn-primary btn-block font-weight-bold">
                        <i class="fas fa-search mr-1"></i> Tampilkan Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 3 Box Keuangan Utama -->
    <div class="row mb-4">
        <!-- Pemasukan -->
        <div class="col-xl-4 col-md-6 mb-3 mb-xl-0">
            <div class="card h-100 mb-0 d-flex flex-column justify-content-center" style="border-left: 5px solid var(--success-color) !important; padding: 1rem 0;">
                <div class="card-body py-2">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1" style="letter-spacing: 0.5px;">Total Pemasukan</div>
                            <div class="h3 font-weight-bold mb-0 text-dark-custom">Rp {{ number_format($total_income, 0, ',', '.') }}</div>
                        </div>
                        <div class="rounded p-3 bg-light text-success" style="background-color: rgba(0, 172, 105, 0.1); color: var(--success-color);">
                            <i class="fas fa-wallet fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pengeluaran -->
        <div class="col-xl-4 col-md-6 mb-3 mb-xl-0">
            <div class="card h-100 mb-0 d-flex flex-column justify-content-center" style="border-left: 5px solid var(--danger-color) !important; padding: 1rem 0;">
                <div class="card-body py-2">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1" style="letter-spacing: 0.5px;">Total Biaya Operasional</div>
                            <div class="h3 font-weight-bold mb-0 text-dark-custom">Rp {{ number_format($total_expenses, 0, ',', '.') }}</div>
                        </div>
                        <div class="rounded p-3 bg-light text-danger" style="background-color: rgba(232, 21, 0, 0.1); color: var(--danger-color);">
                            <i class="fas fa-file-invoice-dollar fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laba Rugi Bersih -->
        <div class="col-xl-4 col-md-12">
            <div class="card h-100 mb-0 d-flex flex-column justify-content-center" style="border-left: 5px solid var(--primary-color) !important; padding: 1rem 0;">
                <div class="card-body py-2">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1" style="letter-spacing: 0.5px;">Laba Bersih (P&L)</div>
                            <div class="h3 font-weight-bold mb-0 text-dark-custom">Rp {{ number_format($net_profit, 0, ',', '.') }}</div>
                        </div>
                        <div class="rounded p-3 bg-light text-primary" style="background-color: rgba(0, 97, 242, 0.1); color: var(--primary-color);">
                            <i class="fas fa-calculator fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ROI Section -->
    <div class="row mb-4">
        <!-- Kendaraan Paling Untung -->
        <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="card h-100 mb-0">
                <div class="card-header border-0 pb-0">
                    <h5 class="font-weight-bold mb-0 text-success"><i class="fas fa-arrow-circle-up mr-2"></i> Top 5 ROI Kendaraan (Menguntungkan)</h5>
                </div>
                <div class="card-body p-0 mt-3">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Unit Mobil</th>
                                    <th>Sewa Selesai</th>
                                    <th>Pemasukan</th>
                                    <th>Servis</th>
                                    <th>Profit Bersih</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($profitable_cars as $car)
                                <tr>
                                    <td>
                                        <div class="font-weight-bold text-dark-custom" style="font-size: 0.9rem;">{{ $car->nama_mobil }}</div>
                                        <span class="badge badge-secondary mt-1" style="font-size: 0.65rem !important;">{{ $car->plat_nomor }}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-primary">{{ $car->total_rented }} Kali</span>
                                    </td>
                                    <td class="font-weight-bold text-dark-custom">Rp {{ number_format($car->total_revenue, 0, ',', '.') }}</td>
                                    <td class="text-danger font-weight-medium">Rp {{ number_format($car->total_service_cost, 0, ',', '.') }}</td>
                                    <td class="text-success font-weight-bold" style="font-size: 0.95rem;">Rp {{ number_format($car->net_car_profit, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted-custom py-4">Belum ada data profit kendaraan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kendaraan Paling Rugi -->
        <div class="col-lg-6">
            <div class="card h-100 mb-0">
                <div class="card-header border-0 pb-0">
                    <h5 class="font-weight-bold mb-0 text-danger"><i class="fas fa-arrow-circle-down mr-2"></i> Top 5 Boros / Servis Tinggi</h5>
                </div>
                <div class="card-body p-0 mt-3">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Unit Mobil</th>
                                    <th>Sewa Selesai</th>
                                    <th>Pemasukan</th>
                                    <th>Servis</th>
                                    <th>Profit Bersih</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($costly_cars as $car)
                                <tr>
                                    <td>
                                        <div class="font-weight-bold text-dark-custom" style="font-size: 0.9rem;">{{ $car->nama_mobil }}</div>
                                        <span class="badge badge-secondary mt-1" style="font-size: 0.65rem !important;">{{ $car->plat_nomor }}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-primary">{{ $car->total_rented }} Kali</span>
                                    </td>
                                    <td class="font-weight-bold text-dark-custom">Rp {{ number_format($car->total_revenue, 0, ',', '.') }}</td>
                                    <td class="text-danger font-weight-medium">Rp {{ number_format($car->total_service_cost, 0, ',', '.') }}</td>
                                    <td class="text-danger font-weight-bold" style="font-size: 0.95rem;">Rp {{ number_format($car->net_car_profit, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted-custom py-4">Belum ada data pengeluaran kendaraan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pemasukan Harian & Kategori Pengeluaran -->
    <div class="row">
        <!-- Rincian Pemasukan Harian -->
        <div class="col-lg-7 mb-4 mb-lg-0">
            <div class="card h-100 mb-0">
                <div class="card-header border-0 pb-0">
                    <h5 class="font-weight-bold mb-0 text-primary"><i class="fas fa-calendar-day mr-2"></i> Rincian Pemasukan Harian</h5>
                </div>
                <div class="card-body p-0 mt-3">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal Transaksi</th>
                                    <th>Total Jumlah Masuk</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($daily_revenues as $rev)
                                <tr>
                                    <td class="font-weight-medium">{{ $rev->payment_date ? $rev->payment_date->format('d M Y') : '' }}</td>
                                    <td><strong class="text-success" style="font-size: 0.95rem;">Rp {{ number_format($rev->total, 0, ',', '.') }}</strong></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted-custom py-4">Tidak ada pemasukan tercatat untuk periode ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rincian Kategori Pengeluaran -->
        <div class="col-lg-5">
            <div class="card h-100 mb-0">
                <div class="card-header border-0 pb-0">
                    <h5 class="font-weight-bold mb-0 text-danger"><i class="fas fa-chart-pie mr-2"></i> Pengeluaran Per Kategori</h5>
                </div>
                <div class="card-body p-0 mt-3">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Kategori Operasional</th>
                                    <th>Jumlah Pengeluaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($expense_categories as $cat)
                                <tr>
                                    <td>
                                        <span class="badge badge-secondary font-weight-bold" style="font-size: 0.75rem !important;">{{ strtoupper($cat->type) }}</span>
                                    </td>
                                    <td><strong class="text-danger" style="font-size: 0.95rem;">Rp {{ number_format($cat->total, 0, ',', '.') }}</strong></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted-custom py-4">Tidak ada pengeluaran operasional tercatat dalam periode ini.</td>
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
