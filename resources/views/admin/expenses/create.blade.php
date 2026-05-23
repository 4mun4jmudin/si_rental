@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-plus-circle text-primary"></i> Catat Biaya Pengeluaran</h1>
        <a href="{{ route('admin.expenses.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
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
            <form action="{{ route('admin.expenses.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="type" class="font-weight-bold text-muted">Kategori Pengeluaran</label>
                        <select name="type" id="type" class="form-control" required>
                            <option value="bensin">Bensin / BBM</option>
                            <option value="servis">Servis / Perawatan Kendaraan</option>
                            <option value="pajak">Pajak Kendaraan STNK</option>
                            <option value="gaji">Gaji Sopir / Karyawan</option>
                            <option value="cuci kendaraan">Cuci Mobil</option>
                            <option value="parkir">Parkir & Karcis Tol</option>
                            <option value="lain-lain">Lain-Lain</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="amount" class="font-weight-bold text-muted">Jumlah Pengeluaran (Rp)</label>
                        <input type="number" name="amount" id="amount" class="form-control" placeholder="Contoh: 150000" value="{{ old('amount') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="date" class="font-weight-bold text-muted">Tanggal Biaya</label>
                        <input type="date" name="date" id="date" class="form-control" value="{{ now()->toDateString() }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="description" class="font-weight-bold text-muted">Keterangan / Deskripsi Biaya</label>
                        <input type="text" name="description" id="description" class="form-control" placeholder="Contoh: Bensin Pertamax Toyota Avanza" value="{{ old('description') }}" required>
                    </div>
                </div>
                <hr>
                <button type="submit" class="btn btn-primary px-4">Simpan Biaya Pengeluaran</button>
            </form>
        </div>
    </div>
</div>
@endsection
