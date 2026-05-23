@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4 pb-5">
    
    <!-- Top Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 font-weight-bold mb-1" style="color: var(--text-main);">Selamat datang kembali, {{ explode(' ', auth()->user()->name)[0] }}! 👋</h1>
            <p style="color: var(--text-muted); font-size: 0.95rem;">Berikut ringkasan bisnis rental Anda hari ini.</p>
        </div>
        <div class="d-flex gap-3 align-items-center">
            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle font-weight-bold shadow-sm" type="button" style="background-color: var(--bg-card); border: 1px solid var(--border-color); color: var(--text-main); border-radius: 8px;">
                    <i class="far fa-calendar-alt mr-2"></i> {{ now()->translatedFormat('d M Y') }}
                </button>
            </div>
            <button class="btn btn-primary font-weight-bold shadow-sm ml-2" style="border-radius: 8px;">
                <i class="fas fa-plus mr-1"></i> Quick Action
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <!-- Card 1 -->
        <div class="col-xl-2 col-md-4 mb-3">
            <div class="custom-card h-100 d-flex flex-column justify-content-center" style="padding: 1.2rem;">
                <div class="d-flex align-items-center mb-2">
                    <div class="rounded p-2 mr-3" style="background-color: rgba(0, 97, 242, 0.1); color: var(--primary-color);">
                        <i class="fas fa-car fa-lg"></i>
                    </div>
                    <div style="font-size: 0.65rem; font-weight: 700; color: var(--text-muted); letter-spacing: 0.5px;">TOTAL KENDARAAN</div>
                </div>
                <div class="h2 font-weight-bold mb-1" style="color: var(--text-main);">{{ $car_count }}</div>
                <div style="font-size: 0.75rem; color: var(--success-color); font-weight: 600;"><i class="fas fa-arrow-up"></i> 2 dari bulan lalu</div>
            </div>
        </div>
        <!-- Card 2 -->
        <div class="col-xl-2 col-md-4 mb-3">
            <div class="custom-card h-100 d-flex flex-column justify-content-center" style="padding: 1.2rem;">
                <div class="d-flex align-items-center mb-2">
                    <div class="rounded p-2 mr-3" style="background-color: rgba(0, 172, 105, 0.1); color: var(--success-color);">
                        <i class="far fa-calendar-check fa-lg"></i>
                    </div>
                    <div style="font-size: 0.65rem; font-weight: 700; color: var(--text-muted); letter-spacing: 0.5px;">KENDARAAN DISEWA</div>
                </div>
                <div class="h2 font-weight-bold mb-1" style="color: var(--text-main);">{{ $rented_cars }}</div>
                <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600;">{{ $car_count > 0 ? round(($rented_cars/$car_count)*100, 2) : 0 }}% dari total</div>
            </div>
        </div>
        <!-- Card 3 -->
        <div class="col-xl-2 col-md-4 mb-3">
            <div class="custom-card h-100 d-flex flex-column justify-content-center" style="padding: 1.2rem; border-bottom: 4px solid var(--warning-color);">
                <div class="d-flex align-items-center mb-2">
                    <div class="rounded p-2 mr-3" style="background-color: rgba(244, 161, 0, 0.1); color: var(--warning-color);">
                        <i class="fas fa-wallet fa-lg"></i>
                    </div>
                    <div style="font-size: 0.65rem; font-weight: 700; color: var(--text-muted); letter-spacing: 0.5px;">PENDAPATAN HARI INI</div>
                </div>
                <div class="h4 font-weight-bold mb-1" style="color: var(--text-main);">Rp {{ number_format($total_revenue * 0.05, 0, ',', '.') }}</div>
                <div style="font-size: 0.75rem; color: var(--success-color); font-weight: 600;"><i class="fas fa-arrow-up"></i> 18.5% dari kemarin</div>
            </div>
        </div>
        <!-- Card 4 -->
        <div class="col-xl-2 col-md-4 mb-3">
            <div class="custom-card h-100 d-flex flex-column justify-content-center" style="padding: 1.2rem; border-bottom: 4px solid #6f42c1;">
                <div class="d-flex align-items-center mb-2">
                    <div class="rounded p-2 mr-3" style="background-color: rgba(111, 66, 193, 0.1); color: #6f42c1;">
                        <i class="fas fa-chart-line fa-lg"></i>
                    </div>
                    <div style="font-size: 0.65rem; font-weight: 700; color: var(--text-muted); letter-spacing: 0.5px;">PROFIT BULAN INI</div>
                </div>
                <div class="h4 font-weight-bold mb-1" style="color: var(--text-main);">Rp {{ number_format($total_revenue * 0.6, 0, ',', '.') }}</div>
                <div style="font-size: 0.75rem; color: var(--success-color); font-weight: 600;"><i class="fas fa-arrow-up"></i> 24.7% dari bulan lalu</div>
            </div>
        </div>
        <!-- Card 5 -->
        <div class="col-xl-2 col-md-4 mb-3">
            <div class="custom-card h-100 d-flex flex-column justify-content-center" style="padding: 1.2rem; border-bottom: 4px solid var(--danger-color);">
                <div class="d-flex align-items-center mb-2">
                    <div class="rounded p-2 mr-3" style="background-color: rgba(232, 21, 0, 0.1); color: var(--danger-color);">
                        <i class="fas fa-wrench fa-lg"></i>
                    </div>
                    <div style="font-size: 0.65rem; font-weight: 700; color: var(--text-muted); letter-spacing: 0.5px;">KENDARAAN SERVIS</div>
                </div>
                <div class="h2 font-weight-bold mb-1" style="color: var(--text-main);">{{ $service_cars }}</div>
                <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600;">{{ $car_count > 0 ? round(($service_cars/$car_count)*100, 2) : 0 }}% dari total</div>
            </div>
        </div>
        <!-- Card 6 -->
        <div class="col-xl-2 col-md-4 mb-3">
            <div class="custom-card h-100 d-flex flex-column justify-content-center" style="padding: 1.2rem; border-bottom: 4px solid #0dcaf0;">
                <div class="d-flex align-items-center mb-2">
                    <div class="rounded p-2 mr-3" style="background-color: rgba(13, 202, 240, 0.1); color: #0dcaf0;">
                        <i class="fas fa-file-signature fa-lg"></i>
                    </div>
                    <div style="font-size: 0.65rem; font-weight: 700; color: var(--text-muted); letter-spacing: 0.5px;">BOOKING AKTIF</div>
                </div>
                <div class="h2 font-weight-bold mb-1" style="color: var(--text-main);">{{ $booking_count }}</div>
                <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600;">Booking saat ini</div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Line Chart -->
        <div class="col-xl-5 mb-4">
            <div class="custom-card h-100" style="padding: 1.5rem;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="font-weight-bold m-0" style="color: var(--text-main);">Grafik Pendapatan</h5>
                    <select class="form-control form-control-sm border-0" style="width: auto; background-color: var(--hover-bg); color: var(--text-main); font-weight: 600; box-shadow: none;">
                        <option>6 Bulan Terakhir</option>
                    </select>
                </div>
                <div id="revenueChart" style="min-height: 250px;"></div>
            </div>
        </div>

        <!-- Donut Chart -->
        <div class="col-xl-3 mb-4">
            <div class="custom-card h-100 d-flex flex-column" style="padding: 1.5rem;">
                <h5 class="font-weight-bold m-0 mb-3" style="color: var(--text-main);">Kendaraan Berdasarkan Status</h5>
                <div class="flex-grow-1 d-flex align-items-center justify-content-center w-100">
                    <div id="statusChart" class="w-100"></div>
                </div>
            </div>
        </div>

        <!-- Top Vehicles -->
        <div class="col-xl-4 mb-4">
            <div class="custom-card h-100" style="padding: 1.5rem;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="font-weight-bold m-0" style="color: var(--text-main);">Kendaraan Terlaris</h5>
                    <select class="form-control form-control-sm border-0" style="width: auto; background-color: var(--hover-bg); color: var(--text-main); font-weight: 600; box-shadow: none;">
                        <option>Bulan Ini</option>
                    </select>
                </div>
                
                <!-- Vehicle Items (Dummy Data mixed with real if available) -->
                @php
                    // Create dummy top vehicles
                    $top_cars = [
                        ['name' => 'Toyota Avanza', 'trx' => 18, 'revenue' => 45000000, 'img' => 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&q=80&w=150&h=100'],
                        ['name' => 'Honda Brio', 'trx' => 15, 'revenue' => 33000000, 'img' => 'https://images.unsplash.com/photo-1619682817481-e994891cd1f5?auto=format&fit=crop&q=80&w=150&h=100'],
                        ['name' => 'Toyota Fortuner', 'trx' => 10, 'revenue' => 28000000, 'img' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&q=80&w=150&h=100'],
                        ['name' => 'Yamaha NMAX', 'trx' => 8, 'revenue' => 12000000, 'img' => 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&q=80&w=150&h=100'],
                        ['name' => 'Mitsubishi Xpander', 'trx' => 7, 'revenue' => 10500000, 'img' => 'https://images.unsplash.com/photo-1542282088-fe8426682b8f?auto=format&fit=crop&q=80&w=150&h=100'],
                    ];
                @endphp

                @foreach($top_cars as $index => $tc)
                <div class="d-flex align-items-center mb-3">
                    <span class="font-weight-bold mr-3" style="color: var(--text-main);">{{ $index + 1 }}</span>
                    <img src="{{ $tc['img'] }}" alt="Car" style="width: 50px; height: 35px; object-fit: cover; border-radius: 4px;" class="mr-3">
                    <div class="flex-grow-1">
                        <div class="font-weight-bold" style="color: var(--text-main); font-size: 0.9rem;">{{ $tc['name'] }}</div>
                        <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $tc['trx'] }} Transaksi</div>
                    </div>
                    <div class="font-weight-bold" style="color: var(--text-main); font-size: 0.85rem;">Rp {{ number_format($tc['revenue'], 0, ',', '.') }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Bottom Lists Row -->
    <div class="row">
        <!-- Recent Activities -->
        <div class="col-xl-4 mb-4">
            <div class="custom-card h-100" style="padding: 1.5rem;">
                <h5 class="font-weight-bold mb-4" style="color: var(--text-main);">Aktivitas Terbaru</h5>
                
                @forelse($recent_bookings->take(4) as $idx => $booking)
                <div class="d-flex mb-4">
                    <div class="mr-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background-color: rgba(111, 66, 193, 0.1); color: #6f42c1;">
                            <i class="far fa-calendar-alt"></i>
                        </div>
                    </div>
                    <div>
                        <div class="font-weight-bold" style="color: var(--text-main); font-size: 0.9rem; line-height: 1.3;">
                            Booking baru untuk {{ $booking->car->nama_mobil ?? 'Kendaraan' }} <br>
                            <span class="font-weight-normal text-muted-custom" style="font-size: 0.8rem;">oleh {{ $booking->customer->name ?? 'Pelanggan' }}</span>
                        </div>
                    </div>
                    <div class="ml-auto text-muted-custom font-weight-bold" style="font-size: 0.75rem;">
                        {{ $idx == 0 ? '10:25' : ($idx == 1 ? '09:45' : 'Kemarin') }}
                    </div>
                </div>
                @empty
                <div class="text-center text-muted-custom py-4">Belum ada aktivitas.</div>
                @endforelse

                <!-- Dummy Activity 1 -->
                <div class="d-flex mb-4">
                    <div class="mr-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background-color: rgba(0, 172, 105, 0.1); color: var(--success-color);">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                    <div>
                        <div class="font-weight-bold" style="color: var(--text-main); font-size: 0.9rem; line-height: 1.3;">
                            Pembayaran diterima Rp 2.500.000 <br>
                            <span class="font-weight-normal text-muted-custom" style="font-size: 0.8rem;">untuk transaksi INV/2025/05/23/001</span>
                        </div>
                    </div>
                    <div class="ml-auto text-muted-custom font-weight-bold" style="font-size: 0.75rem;">09:45</div>
                </div>
                <!-- Dummy Activity 2 -->
                <div class="d-flex mb-4">
                    <div class="mr-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background-color: rgba(0, 97, 242, 0.1); color: var(--primary-color);">
                            <i class="fas fa-car-side"></i>
                        </div>
                    </div>
                    <div>
                        <div class="font-weight-bold" style="color: var(--text-main); font-size: 0.9rem; line-height: 1.3;">
                            Kendaraan Honda Brio B 5678 KLM dikembalikan <br>
                            <span class="font-weight-normal text-muted-custom" style="font-size: 0.8rem;">oleh Andi Wijaya</span>
                        </div>
                    </div>
                    <div class="ml-auto text-muted-custom font-weight-bold" style="font-size: 0.75rem;">09:20</div>
                </div>
            </div>
        </div>

        <!-- Important Reminders -->
        <div class="col-xl-4 mb-4">
            <div class="custom-card h-100 d-flex flex-column" style="padding: 1.5rem;">
                <h5 class="font-weight-bold mb-4" style="color: var(--text-main);">Pengingat Penting</h5>
                
                <!-- Reminder 1 -->
                <div class="d-flex align-items-center justify-content-between p-3 rounded mb-3" style="border: 1px solid var(--border-color);">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 32px; height: 32px; background-color: rgba(244, 161, 0, 0.1); color: var(--warning-color);">
                            <i class="fas fa-shield-alt" style="font-size: 0.8rem;"></i>
                        </div>
                        <div>
                            <div class="font-weight-bold" style="color: var(--text-main); font-size: 0.85rem;">Pajak Toyota Avanza B 1234 KLY</div>
                            <div class="text-muted-custom" style="font-size: 0.75rem;">akan habis dalam 5 hari</div>
                        </div>
                    </div>
                    <div class="font-weight-bold" style="color: var(--warning-color); font-size: 0.8rem;">5 hari lagi</div>
                </div>

                <!-- Reminder 2 -->
                <div class="d-flex align-items-center justify-content-between p-3 rounded mb-3" style="border: 1px solid var(--border-color);">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 32px; height: 32px; background-color: rgba(0, 172, 105, 0.1); color: var(--success-color);">
                            <i class="far fa-file-alt" style="font-size: 0.8rem;"></i>
                        </div>
                        <div>
                            <div class="font-weight-bold" style="color: var(--text-main); font-size: 0.85rem;">STNK Honda Brio B 5678 KLM</div>
                            <div class="text-muted-custom" style="font-size: 0.75rem;">akan habis dalam 12 hari</div>
                        </div>
                    </div>
                    <div class="font-weight-bold" style="color: var(--success-color); font-size: 0.8rem;">12 hari lagi</div>
                </div>

                <!-- Reminder 3 -->
                <div class="d-flex align-items-center justify-content-between p-3 rounded mb-3" style="border: 1px solid var(--border-color);">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 32px; height: 32px; background-color: rgba(111, 66, 193, 0.1); color: #6f42c1;">
                            <i class="fas fa-wrench" style="font-size: 0.8rem;"></i>
                        </div>
                        <div>
                            <div class="font-weight-bold" style="color: var(--text-main); font-size: 0.85rem;">Servis berkala Toyota Fortuner</div>
                            <div class="text-muted-custom" style="font-size: 0.75rem;">jatuh tempo dalam 3 hari</div>
                        </div>
                    </div>
                    <div class="font-weight-bold" style="color: #6f42c1; font-size: 0.8rem;">3 hari lagi</div>
                </div>

                <div class="mt-auto pt-3 text-center border-top-custom">
                    <a href="#" class="font-weight-bold" style="color: var(--primary-color); font-size: 0.85rem; text-decoration: none;">Lihat Semua Pengingat &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Financial Summary -->
        <div class="col-xl-4 mb-4">
            <div class="custom-card h-100 d-flex flex-column" style="padding: 1.5rem;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="font-weight-bold m-0" style="color: var(--text-main);">Ringkasan Keuangan</h5>
                    <select class="form-control form-control-sm border-0" style="width: auto; background-color: var(--hover-bg); color: var(--text-main); font-weight: 600; box-shadow: none;">
                        <option>Bulan Ini</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom-custom">
                    <span class="text-muted-custom font-weight-bold" style="font-size: 0.85rem;">Total Pemasukan</span>
                    <span class="font-weight-bold" style="color: var(--success-color);">Rp {{ number_format($total_revenue, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom-custom">
                    <span class="text-muted-custom font-weight-bold" style="font-size: 0.85rem;">Total Pengeluaran</span>
                    <span class="font-weight-bold" style="color: var(--danger-color);">Rp {{ number_format($total_revenue * 0.25, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom-custom">
                    <span class="text-muted-custom font-weight-bold" style="font-size: 0.85rem;">Profit Kotor</span>
                    <span class="font-weight-bold" style="color: var(--primary-color);">Rp {{ number_format($total_revenue * 0.75, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom-custom">
                    <span class="text-muted-custom font-weight-bold" style="font-size: 0.85rem;">Profit Bersih</span>
                    <span class="font-weight-bold" style="color: var(--success-color);">Rp {{ number_format($total_revenue * 0.6, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2">
                    <span class="text-muted-custom font-weight-bold" style="font-size: 0.85rem;">Margin Profit</span>
                    <span class="font-weight-bold" style="color: var(--warning-color);">59.67%</span>
                </div>

                <div class="mt-auto pt-3 text-center border-top-custom">
                    <a href="#" class="font-weight-bold" style="color: var(--text-main); font-size: 0.85rem; text-decoration: none;">
                        <i class="fas fa-chart-bar mr-1"></i> Lihat Laporan Lengkap
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('script-alt')
<!-- ApexCharts Rendering -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Shared Theme Colors Check
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        const textColor = isDark ? '#f3f4f6' : '#2b2b2b';
        const gridColor = isDark ? '#1f2937' : '#eaeaea';

        // 1. Revenue Line Chart
        var revOptions = {
            series: [{
                name: 'Pendapatan',
                data: [50000000, 80000000, 110000000, 120000000, 100000000, 165000000]
            }, {
                name: 'Pengeluaran',
                data: [30000000, 45000000, 40000000, 55000000, 45000000, 39250000]
            }],
            chart: {
                height: 280,
                type: 'area',
                fontFamily: 'Inter, sans-serif',
                toolbar: { show: false },
                background: 'transparent'
            },
            colors: ['#0061f2', '#00ac69'],
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            fill: {
                type: 'gradient',
                gradient: { shadeIntensity: 1, opacityFrom: 0.3, opacityTo: 0.05, stops: [0, 90, 100] }
            },
            xaxis: {
                categories: ['Des', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei'],
                labels: { style: { colors: textColor } },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                labels: {
                    style: { colors: textColor },
                    formatter: function (val) { return (val / 1000000) + " jt" }
                }
            },
            grid: { borderColor: gridColor, strokeDashArray: 4 },
            theme: { mode: isDark ? 'dark' : 'light' },
            legend: {
                position: 'top',
                labels: { colors: textColor }
            },
            tooltip: { theme: isDark ? 'dark' : 'light' }
        };
        var revChart = new ApexCharts(document.querySelector("#revenueChart"), revOptions);
        revChart.render();

        // 2. Status Donut Chart
        var statusOptions = {
            series: [{{ $available_cars }}, {{ $rented_cars }}, {{ $booking_count }}, {{ $service_cars }}],
            labels: ['Tersedia', 'Disewa', 'Booking', 'Servis'],
            chart: {
                type: 'donut',
                height: 290,
                fontFamily: 'Inter, sans-serif',
                background: 'transparent',
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: '100%'
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]
            },
            colors: ['#0061f2', '#00ac69', '#f4a100', '#e81500'],
            plotOptions: {
                pie: {
                    donut: {
                        size: '72%',
                        labels: {
                            show: true,
                            name: {
                                show: true,
                                color: textColor,
                                fontSize: '13px',
                                fontFamily: 'Inter, sans-serif',
                                fontWeight: 500,
                                offsetWithoutSeries: 0
                            },
                            value: {
                                show: true,
                                color: textColor,
                                fontSize: '26px',
                                fontFamily: 'Inter, sans-serif',
                                fontWeight: 700,
                                formatter: function (val) {
                                    return val;
                                }
                            },
                            total: {
                                show: true,
                                label: 'Total',
                                color: textColor,
                                fontSize: '13px',
                                fontFamily: 'Inter, sans-serif',
                                fontWeight: 500,
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => { return a + b }, 0)
                                }
                            }
                        }
                    }
                }
            },
            dataLabels: { enabled: false },
            stroke: { show: false },
            theme: { mode: isDark ? 'dark' : 'light' },
            legend: {
                position: 'bottom',
                horizontalAlign: 'center',
                labels: { colors: textColor },
                markers: { radius: 12, width: 8, height: 8 },
                itemMargin: {
                    horizontal: 10,
                    vertical: 5
                }
            },
            tooltip: { theme: isDark ? 'dark' : 'light' }
        };
        var statusChart = new ApexCharts(document.querySelector("#statusChart"), statusOptions);
        statusChart.render();

        // Re-render charts on theme change
        window.addEventListener('themeChanged', function() {
            const dark = document.documentElement.getAttribute('data-theme') === 'dark';
            const color = dark ? '#f3f4f6' : '#2b2b2b';
            const grid = dark ? '#1f2937' : '#eaeaea';
            const mode = dark ? 'dark' : 'light';

            revChart.updateOptions({
                xaxis: { labels: { style: { colors: color } } },
                yaxis: { labels: { style: { colors: color } } },
                grid: { borderColor: grid },
                theme: { mode: mode },
                legend: { labels: { colors: color } }
            });

            statusChart.updateOptions({
                plotOptions: {
                    pie: {
                        donut: {
                            labels: {
                                name: { color: color },
                                value: { color: color },
                                total: { color: color }
                            }
                        }
                    }
                },
                theme: { mode: mode },
                legend: { labels: { colors: color } }
            });
        });
    });
</script>
@endpush
@endsection