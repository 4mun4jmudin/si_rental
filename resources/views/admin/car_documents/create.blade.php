@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-plus-circle text-primary"></i> Tambah Dokumen Kendaraan</h1>
        <a href="{{ route('admin.car_documents.index') }}" class="btn btn-secondary btn-sm shadow-sm rounded-pill px-3">
            Kembali
        </a>
    </div>

    <!-- Error Handling -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow-sm border-0 rounded-2xl mb-4">
        <div class="card-body p-4">
            <form action="{{ route('admin.car_documents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="car_id" class="font-weight-bold text-muted">Pilih Kendaraan / Armada</label>
                        <select name="car_id" id="car_id" class="form-control rounded-lg" required>
                            <option value="">-- Pilih Kendaraan --</option>
                            @foreach($cars as $car)
                                <option value="{{ $car->id }}" {{ old('car_id') == $car->id ? 'selected' : '' }}>
                                    {{ $car->nama_mobil }} (Plat: {{ $car->plat_nomor }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="nama_dokumen" class="font-weight-bold text-muted">Jenis / Nama Dokumen</label>
                        <select name="nama_dokumen" id="nama_dokumen" class="form-control rounded-lg" required>
                            <option value="">-- Pilih Dokumen --</option>
                            <option value="STNK" {{ old('nama_dokumen') == 'STNK' ? 'selected' : '' }}>STNK (Surat Tanda Nomor Kendaraan)</option>
                            <option value="BPKB" {{ old('nama_dokumen') == 'BPKB' ? 'selected' : '' }}>BPKB (Buku Pemilik Kendaraan Bermotor)</option>
                            <option value="KIR" {{ old('nama_dokumen') == 'KIR' ? 'selected' : '' }}>KIR (Uji Kendaraan Bermotor)</option>
                            <option value="Asuransi" {{ old('nama_dokumen') == 'Asuransi' ? 'selected' : '' }}>Asuransi</option>
                            <option value="Pajak Tahunan" {{ old('nama_dokumen') == 'Pajak Tahunan' ? 'selected' : '' }}>Pajak Tahunan</option>
                            <option value="Lainnya" {{ old('nama_dokumen') == 'Lainnya' ? 'selected' : '' }}>Lainnya / Surat Lain</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="nomor_dokumen" class="font-weight-bold text-muted">Nomor Dokumen</label>
                        <input type="text" name="nomor_dokumen" id="nomor_dokumen" class="form-control rounded-lg" placeholder="Masukkan nomor dokumen..." value="{{ old('nomor_dokumen') }}" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="tanggal_terbit" class="font-weight-bold text-muted">Tanggal Terbit</label>
                        <input type="date" name="tanggal_terbit" id="tanggal_terbit" class="form-control rounded-lg" value="{{ old('tanggal_terbit') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="tanggal_kadaluarsa" class="font-weight-bold text-muted">Tanggal Kadaluarsa (Expired)</label>
                        <input type="date" name="tanggal_kadaluarsa" id="tanggal_kadaluarsa" class="form-control rounded-lg" value="{{ old('tanggal_kadaluarsa') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="file_dokumen" class="font-weight-bold text-muted">Scan / File Dokumen</label>
                        <input type="file" name="file_dokumen" id="file_dokumen" class="form-control-file">
                        <small class="text-muted">Gunakan format PDF, JPG, JPEG, PNG. Maksimal 4MB.</small>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="keterangan" class="font-weight-bold text-muted">Keterangan / Catatan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control rounded-lg" rows="3" placeholder="Tambahkan catatan khusus jika ada...">{{ old('keterangan') }}</textarea>
                    </div>
                </div>

                <hr class="my-4">
                
                <div class="d-flex justify-content-end">
                    <button type="reset" class="btn btn-light rounded-pill px-4 mr-2">Reset</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Dokumen</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
