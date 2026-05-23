@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-key text-primary"></i> Daftarkan Rental / Booking Baru</h1>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.bookings.store') }}" method="POST">
                @csrf
                <div class="row">
                    <!-- Informasi Pelanggan -->
                    <div class="col-md-6 mb-3">
                        <label for="customer_id" class="font-weight-bold text-muted">Pilih Pelanggan</label>
                        <select name="customer_id" id="customer_id" class="form-control" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" data-rating="{{ $customer->rating }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }} (NIK: {{ $customer->nik }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Pilih Mobil -->
                    <div class="col-md-6 mb-3">
                        <label for="car_id" class="font-weight-bold text-muted">Pilih Kendaraan</label>
                        <select name="car_id" id="car_id" class="form-control" required>
                            <option value="">-- Pilih Kendaraan --</option>
                            @foreach($cars as $car)
                                <option value="{{ $car->id }}" data-price="{{ $car->price }}" {{ old('car_id') == $car->id ? 'selected' : '' }}>
                                    {{ $car->nama_mobil }} ({{ $car->plat_nomor }}) - Rp {{ number_format($car->price, 0) }}/Hari
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tanggal Sewa -->
                    <div class="col-md-6 mb-3">
                        <label for="start_date" class="font-weight-bold text-muted">Tanggal Pinjam</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" value="{{ old('start_date', now()->toDateString()) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="end_date" class="font-weight-bold text-muted">Tanggal Kembali</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date') }}" required>
                    </div>

                    <!-- Lepas Kunci / Dengan Sopir -->
                    <div class="col-md-6 mb-3">
                        <label for="type" class="font-weight-bold text-muted">Metode Sewa</label>
                        <select name="type" id="type" class="form-control" required>
                            <option value="lepas kunci" {{ old('type') == 'lepas kunci' ? 'selected' : '' }}>Lepas Kunci (Tanpa Sopir)</option>
                            <option value="dengan sopir" {{ old('type') == 'dengan sopir' ? 'selected' : '' }}>Dengan Sopir</option>
                        </select>
                    </div>

                    <!-- Pilih Sopir -->
                    <div class="col-md-6 mb-3" id="driver-container" style="display: none;">
                        <label for="driver_id" class="font-weight-bold text-muted">Pilih Sopir / Driver</label>
                        <select name="driver_id" id="driver_id" class="form-control">
                            <option value="">-- Pilih Sopir --</option>
                            @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}" data-rate="{{ $driver->daily_rate }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                                    {{ $driver->name }} - Rp {{ number_format($driver->daily_rate, 0) }}/Hari
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Keuangan Input -->
                    <div class="col-md-4 mb-3">
                        <label for="dp" class="font-weight-bold text-muted">Uang Muka / DP (Rp) - Opsional</label>
                        <input type="number" name="dp" id="dp" class="form-control" placeholder="Contoh: 100000" value="{{ old('dp', 0) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="diskon" class="font-weight-bold text-muted">Diskon / Potongan Harga (Rp)</label>
                        <input type="number" name="diskon" id="diskon" class="form-control" placeholder="Contoh: 20000" value="{{ old('diskon', 0) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="kilometer_awal" class="font-weight-bold text-muted">Kilometer Awal Kendaraan (KM)</label>
                        <input type="number" name="kilometer_awal" id="kilometer_awal" class="form-control" placeholder="Contoh: 12500" value="{{ old('kilometer_awal', 0) }}" required>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="catatan" class="font-weight-bold text-muted">Catatan Tambahan</label>
                        <textarea name="catatan" id="catatan" class="form-control" rows="2" placeholder="Catatan khusus tujuan perjalanan, jaminan KTP/Motor, dll">{{ old('catatan') }}</textarea>
                    </div>
                </div>

                <!-- Estimasi Ringkasan Pembayaran (Live Preview!) -->
                <div class="card bg-light border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="font-weight-bold text-primary mb-3"><i class="fas fa-calculator"></i> Estimasi Rincian Sewa</h5>
                        <div class="row text-sm">
                            <div class="col-md-3 mb-2">
                                <span>Lama Sewa:</span> <strong id="preview-days">0 Hari</strong>
                            </div>
                            <div class="col-md-3 mb-2">
                                <span>Tarif Dasar Armada:</span> <strong id="preview-car-rate">Rp 0</strong>
                            </div>
                            <div class="col-md-3 mb-2">
                                <span>Tarif Sopir (Jika Ada):</span> <strong id="preview-driver-rate">Rp 0</strong>
                            </div>
                            <div class="col-md-3 mb-2">
                                <span>Estimasi Total Akhir:</span> <h4 class="font-weight-bold text-success d-inline ml-1" id="preview-total">Rp 0</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>
                <button type="submit" class="btn btn-primary px-4">Daftarkan & Cetak Faktur</button>
            </form>
        </div>
    </div>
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

        // Preview Element
        const previewDays = document.getElementById('preview-days');
        const previewCarRate = document.getElementById('preview-car-rate');
        const previewDriverRate = document.getElementById('preview-driver-rate');
        const previewTotal = document.getElementById('preview-total');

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

            // Set previews
            previewDays.innerText = `${days} Hari`;
            previewCarRate.innerText = 'Rp ' + carPrice.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            previewDriverRate.innerText = 'Rp ' + driverRate.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            previewTotal.innerText = 'Rp ' + finalTotal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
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
