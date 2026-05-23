@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-plus-circle text-primary"></i> Tambah Banner Slider Baru</h1>
        <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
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
            <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="image" class="font-weight-bold text-muted">Gambar Slide Banner</label>
                        <input type="file" name="image" id="image" class="form-control-file" required>
                        <small class="text-muted">Resolusi disarankan: 1920x800 px. Maks 2MB.</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="title" class="font-weight-bold text-muted">Judul Slider (Opsional)</label>
                        <input type="text" name="title" id="title" class="form-control" placeholder="Contoh: Sewa Lepas Kunci Murah" value="{{ old('title') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="subtitle" class="font-weight-bold text-muted">Subjudul / Keterangan Singkat (Opsional)</label>
                        <input type="text" name="subtitle" id="subtitle" class="form-control" placeholder="Contoh: Diskon khusus hari raya keagamaan" value="{{ old('subtitle') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="link" class="font-weight-bold text-muted">Tautan URL Promosi (Opsional)</label>
                        <input type="text" name="link" id="link" class="form-control" placeholder="Contoh: /daftar-mobil" value="{{ old('link') }}">
                    </div>
                </div>
                <hr>
                <button type="submit" class="btn btn-primary px-4">Simpan Slider</button>
            </form>
        </div>
    </div>
</div>
@endsection
