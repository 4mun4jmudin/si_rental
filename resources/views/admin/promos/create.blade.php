@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-plus-circle text-primary"></i> Buat Voucher Diskon Baru</h1>
        <a href="{{ route('admin.promos.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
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
            <form action="{{ route('admin.promos.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="code" class="font-weight-bold text-muted">Kode Voucher (Kapital tanpa spasi)</label>
                        <input type="text" name="code" id="code" class="form-control" placeholder="Contoh: PROMOAWALTAHUN" value="{{ old('code') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="name" class="font-weight-bold text-muted">Nama Promo</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Contoh: Diskon Awal Tahun Baru" value="{{ old('name') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="discount_type" class="font-weight-bold text-muted">Tipe Potongan Diskon</label>
                        <select name="discount_type" id="discount_type" class="form-control" required>
                            <option value="percentage">Persentase (%)</option>
                            <option value="fixed">Nominal Tetap (Rupiah)</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="discount_value" class="font-weight-bold text-muted">Nilai Potongan</label>
                        <input type="number" name="discount_value" id="discount_value" class="form-control" placeholder="Contoh: 10 atau 50000" value="{{ old('discount_value') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="start_date" class="font-weight-bold text-muted">Tanggal Mulai Berlaku</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" value="{{ now()->toDateString() }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="end_date" class="font-weight-bold text-muted">Tanggal Berakhir</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date') }}" required>
                    </div>
                </div>
                <hr>
                <button type="submit" class="btn btn-primary px-4">Simpan Voucher</button>
            </form>
        </div>
    </div>
</div>
@endsection
