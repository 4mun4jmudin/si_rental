@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-edit text-primary"></i> Edit Voucher Diskon</h1>
        <a href="{{ route('admin.promos.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.promos.update', $promo->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="code" class="font-weight-bold text-muted">Kode Voucher</label>
                        <input type="text" name="code" id="code" class="form-control" value="{{ old('code', $promo->code) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="name" class="font-weight-bold text-muted">Nama Promo</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $promo->name) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="discount_type" class="font-weight-bold text-muted">Tipe Potongan Diskon</label>
                        <select name="discount_type" id="discount_type" class="form-control" required>
                            <option value="percentage" {{ old('discount_type', $promo->discount_type) == 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                            <option value="fixed" {{ old('discount_type', $promo->discount_type) == 'fixed' ? 'selected' : '' }}>Nominal Tetap (Rupiah)</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="discount_value" class="font-weight-bold text-muted">Nilai Potongan</label>
                        <input type="number" name="discount_value" id="discount_value" class="form-control" value="{{ old('discount_value', $promo->discount_value) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="start_date" class="font-weight-bold text-muted">Tanggal Mulai Berlaku</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" value="{{ old('start_date', $promo->start_date ? $promo->start_date->format('Y-m-d') : '') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="end_date" class="font-weight-bold text-muted">Tanggal Berakhir</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date', $promo->end_date ? $promo->end_date->format('Y-m-d') : '') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="is_active" class="font-weight-bold text-muted">Status Aktif</label>
                        <select name="is_active" id="is_active" class="form-control">
                            <option value="1" {{ old('is_active', $promo->is_active) ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ !old('is_active', $promo->is_active) ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>
                <hr>
                <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection
