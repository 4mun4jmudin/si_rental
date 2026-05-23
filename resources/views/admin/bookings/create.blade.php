@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4 pb-5">
    
    <!-- Header Section -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-4 gap-3">
        <div>
            <h1 class="h3 font-weight-bold mb-1" style="color: var(--text-main);"><i class="fas fa-key text-primary mr-2"></i> Transaksi Rental Baru</h1>
            <p class="text-muted-custom mb-0" style="font-size: 0.9rem;">Daftarkan transaksi rental baru dengan live kalkulasi estimasi tagihan.</p>
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-light shadow-sm" style="border: 1px solid var(--border-color);">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 12px;">
            <ul class="mb-0 p-0" style="list-style: none;">
                @foreach($errors->all() as $error)
                    <li><i class="fas fa-exclamation-circle mr-2"></i> {{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Split Layout Grid -->
    <form action="{{ route('admin.bookings.store') }}" method="POST">
        @csrf
        <div class="row">
            <!-- Left Side: Interactive Form (col-lg-8) -->
            <div class="col-lg-8 mb-4">
                <div class="card h-100 mb-0">
                    <div class="card-header border-0 pb-0">
                        <h5 class="font-weight-bold mb-0 text-dark-custom"><i class="fas fa-file-signature text-primary mr-2"></i> Formulir Sewa Kendaraan</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Informasi Pelanggan -->
                            <div class="col-md-6 mb-3">
                                <label for="customer_id">Pilih Pelanggan <span class="text-danger">*</span></label>
                                <select name="customer_id" id="customer_id" class="form-control" required>
                                    <option value="">-- Pilih Pelanggan --</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" data-name="{{ $customer->name }}" data-nik="{{ $customer->nik }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }} (NIK: {{ $customer->nik }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Pilih Mobil -->
                            <div class="col-md-6 mb-3">
                                <label for="car_id">Pilih Unit Kendaraan <span class="text-danger">*</span></label>
                                <select name="car_id" id="car_id" class="form-control" required>
                                    <option value="">-- Pilih Kendaraan --</option>
                                    @foreach($cars as $car)
                                        <option value="{{ $car->id }}" data-name="{{ $car->nama_mobil }}" data-plat="{{ $car->plat_nomor }}" data-price="{{ $car->price }}" {{ old('car_id') == $car->id ? 'selected' : '' }}>
                                            {{ $car->nama_mobil }} ({{ $car->plat_nomor }}) - Rp {{ number_format($car->price, 0, ',', '.') }}/Hari
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Tanggal Sewa -->
                            <div class="col-md-6 mb-3">
                                <label for="start_date">Tanggal Pinjam <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ old('start_date', now()->toDateString()) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="end_date">Tanggal Kembali <span class="text-danger">*</span></label>
                                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date') }}" required>
                            </div>

                            <!-- Lepas Kunci / Dengan Sopir -->
                            <div class="col-md-6 mb-3">
                                <label for="type">Metode Sewa <span class="text-danger">*</span></label>
                                <select name="type" id="type" class="form-control" required>
                                    <option value="lepas kunci" {{ old('type') == 'lepas kunci' ? 'selected' : '' }}>Lepas Kunci (Tanpa Sopir)</option>
                                    <option value="dengan sopir" {{ old('type') == 'dengan sopir' ? 'selected' : '' }}>Dengan Sopir</option>
                                </select>
                            </div>

                            <!-- Pilih Sopir -->
                            <div class="col-md-6 mb-3" id="driver-container" style="display: none;">
                                <label for="driver_id">Pilih Sopir / Driver <span class="text-danger">*</span></label>
                                <select name="driver_id" id="driver_id" class="form-control">
                                    <option value="">-- Pilih Sopir --</option>
                                    @foreach($drivers as $driver)
                                        <option value="{{ $driver->id }}" data-name="{{ $driver->name }}" data-rate="{{ $driver->daily_rate }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                                            {{ $driver->name }} - Rp {{ number_format($driver->daily_rate, 0, ',', '.') }}/Hari
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Detail Biaya Lainnya -->
                            <div class="col-md-4 mb-3">
                                <label for="dp">Uang Muka / DP (Rp)</label>
                                <input type="number" name="dp" id="dp" class="form-control" placeholder="0" value="{{ old('dp', 0) }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="diskon">Diskon / Potongan (Rp)</label>
                                <input type="number" name="diskon" id="diskon" class="form-control" placeholder="0" value="{{ old('diskon', 0) }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="kilometer_awal">KM Awal Kendaraan</label>
                                <input type="number" name="kilometer_awal" id="kilometer_awal" class="form-control" placeholder="Contoh: 12500" value="{{ old('kilometer_awal', 0) }}" required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="catatan">Catatan / Keterangan Jaminan</label>
                                <textarea name="catatan" id="catatan" class="form-control" rows="3" placeholder="Catatan jaminan KTP asli, sepeda motor, atau keterangan rute tujuan perjalanan..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Live Premium Invoice Summary (col-lg-4) -->
            <div class="col-lg-4 mb-4">
                <div class="card h-100 border-0 d-flex flex-column justify-content-between" style="border: 1px solid var(--border-color) !important; background-color: var(--bg-card);">
                    <div class="card-header border-0 pb-0">
                        <h5 class="font-weight-bold mb-0 text-primary"><i class="fas fa-calculator mr-2"></i> Ringkasan Live Tagihan</h5>
                    </div>
                    
                    <div class="card-body flex-grow-1">
                        <!-- Invoice Header Meta -->
                        <div class="p-3 rounded mb-4 text-center d-flex flex-column justify-content-center" style="background-color: var(--hover-bg); border: 1px solid var(--border-color); min-height: 80px;">
                            <span class="text-muted-custom font-weight-bold text-xs uppercase" style="letter-spacing: 0.5px;">Estimasi Total Bayar</span>
                            <div class="h2 font-weight-bold text-success mt-1 mb-0" id="preview-total">Rp 0</div>
                        </div>

                        <!-- Real-time Breakdown List -->
                        <div class="d-flex flex-column gap-3" style="font-size: 0.875rem;">
                            <!-- Unit Pilihan -->
                            <div class="d-flex justify-content-between align-items-center pb-2 border-bottom-custom">
                                <span class="text-muted-custom font-weight-bold">Unit Mobil:</span>
                                <span class="font-weight-bold text-right" id="preview-car-name" style="color: var(--text-main);">Belum dipilih</span>
                            </div>

                            <!-- Tarif Mobil -->
                            <div class="d-flex justify-content-between align-items-center pb-2 border-bottom-custom">
                                <span class="text-muted-custom font-weight-bold">Tarif Unit:</span>
                                <span class="font-weight-bold text-right" id="preview-car-rate" style="color: var(--text-main);">Rp 0 / Hari</span>
                            </div>

                            <!-- Metode & Driver -->
                            <div class="d-flex justify-content-between align-items-center pb-2 border-bottom-custom">
                                <span class="text-muted-custom font-weight-bold">Tarif Driver:</span>
                                <span class="font-weight-bold text-right" id="preview-driver-rate" style="color: var(--text-main);">Rp 0 / Hari</span>
                            </div>

                            <!-- Durasi -->
                            <div class="d-flex justify-content-between align-items-center pb-2 border-bottom-custom">
                                <span class="text-muted-custom font-weight-bold">Durasi Sewa:</span>
                                <span class="badge badge-primary font-weight-bold" id="preview-days">0 Hari</span>
                            </div>

                            <!-- Potongan / Diskon -->
                            <div class="d-flex justify-content-between align-items-center pb-2 border-bottom-custom">
                                <span class="text-muted-custom font-weight-bold">Potongan / Diskon:</span>
                                <span class="font-weight-bold text-danger" id="preview-discount">- Rp 0</span>
                            </div>

                            <!-- DP / Uang Muka -->
                            <div class="d-flex justify-content-between align-items-center pb-2 border-bottom-custom">
                                <span class="text-muted-custom font-weight-bold">Uang Muka (DP):</span>
                                <span class="font-weight-bold text-warning" id="preview-dp">- Rp 0</span>
                            </div>

                            <!-- Sisa Pelunasan -->
                            <div class="d-flex justify-content-between align-items-center pb-2">
                                <span class="text-muted-custom font-weight-bold">Sisa Pelunasan:</span>
                                <span class="font-weight-bold text-primary" style="font-size: 1.05rem;" id="preview-balance">Rp 0</span>
                            </div>
                        </div>
                    </div>

                    <!-- Action buttons inside summary footer -->
                    <div class="card-footer border-0 pt-0 pb-4 bg-transparent">
                        <button type="submit" class="btn btn-primary btn-block font-weight-bold py-3 shadow">
                            <i class="fas fa-print mr-1"></i> Daftarkan & Cetak Invoice
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('script-alt')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const selectCar = document.getElementById('car_id');
        const selectType = document.getElementById('type');
        const selectDriver = document.getElementById('driver_id');
        const driverContainer = document.getElementById('driver-container');
        const startDateInput = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date');
        const discountInput = document.getElementById('diskon');
        const dpInput = document.getElementById('dp');

        // Preview Elements
        const previewDays = document.getElementById('preview-days');
        const previewCarName = document.getElementById('preview-car-name');
        const previewCarRate = document.getElementById('preview-car-rate');
        const previewDriverRate = document.getElementById('preview-driver-rate');
        const previewDiscount = document.getElementById('preview-discount');
        const previewDp = document.getElementById('preview-dp');
        const previewTotal = document.getElementById('preview-total');
        const previewBalance = document.getElementById('preview-balance');

        function toggleDriverContainer() {
            if (selectType.value === 'dengan sopir') {
                driverContainer.style.display = 'block';
                selectDriver.setAttribute('required', 'required');
            } else {
                driverContainer.style.display = 'none';
                selectDriver.removeAttribute('required');
                selectDriver.value = '';
            }
            calculateLiveEstimate();
        }

        function calculateLiveEstimate() {
            const carOption = selectCar.options[selectCar.selectedIndex];
            const driverOption = selectDriver.options[selectDriver.selectedIndex];
            
            const carName = carOption && carOption.value ? carOption.getAttribute('data-name') : 'Belum dipilih';
            const carPrice = carOption && carOption.value ? parseFloat(carOption.getAttribute('data-price')) : 0;
            const driverRate = driverOption && driverOption.value ? parseFloat(driverOption.getAttribute('data-rate')) : 0;
            
            const startStr = startDateInput.value;
            const endStr = endDateInput.value;
            
            let days = 0;
            if (startStr && endStr) {
                const start = new Date(startStr);
                const end = new Date(endStr);
                const diffTime = Math.abs(end - start);
                days = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                if (days <= 0) days = 1;
            }

            const discount = parseFloat(discountInput.value) || 0;
            const dp = parseFloat(dpInput.value) || 0;

            const baseTotal = (carPrice + driverRate) * days;
            const finalTotal = Math.max(0, baseTotal - discount);
            const balanceTotal = Math.max(0, finalTotal - dp);

            // Set previews
            previewDays.innerText = `${days} Hari`;
            previewCarName.innerText = carName;
            previewCarRate.innerText = 'Rp ' + carPrice.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + ' / Hari';
            previewDriverRate.innerText = 'Rp ' + driverRate.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + ' / Hari';
            previewDiscount.innerText = '- Rp ' + discount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            previewDp.innerText = '- Rp ' + dp.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            previewTotal.innerText = 'Rp ' + finalTotal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            previewBalance.innerText = 'Rp ' + balanceTotal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        selectType.addEventListener('change', toggleDriverContainer);
        selectCar.addEventListener('change', calculateLiveEstimate);
        selectDriver.addEventListener('change', calculateLiveEstimate);
        startDateInput.addEventListener('change', calculateLiveEstimate);
        endDateInput.addEventListener('change', calculateLiveEstimate);
        discountInput.addEventListener('input', calculateLiveEstimate);
        dpInput.addEventListener('input', calculateLiveEstimate);

        // Initial setup
        toggleDriverContainer();
    });
</script>
@endpush
@endsection
