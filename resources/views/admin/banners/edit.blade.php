@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-edit text-primary"></i> Edit Banner Slider</h1>
        <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="image" class="font-weight-bold text-muted">Gambar Slide Baru (Abaikan jika tidak ingin diubah)</label>
                        <input type="file" name="image" id="image" class="form-control-file mb-2">
                        @if($banner->image)
                            <img src="{{ asset('storage/' . $banner->image) }}" class="img-fluid rounded border mb-2 d-block" style="width: 250px; height: 100px; object-fit: cover;">
                        @endif
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="title" class="font-weight-bold text-muted">Judul Slider</label>
                        <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $banner->title) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="subtitle" class="font-weight-bold text-muted">Subjudul</label>
                        <input type="text" name="subtitle" id="subtitle" class="form-control" value="{{ old('subtitle', $banner->subtitle) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="link" class="font-weight-bold text-muted">Tautan URL Promosi</label>
                        <input type="text" name="link" id="link" class="form-control" value="{{ old('link', $banner->link) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="is_active" class="font-weight-bold text-muted">Status Tampil</label>
                        <select name="is_active" id="is_active" class="form-control">
                            <option value="1" {{ old('is_active', $banner->is_active) ? 'selected' : '' }}>Tampil / Aktif</option>
                            <option value="0" {{ !old('is_active', $banner->is_active) ? 'selected' : '' }}>Sembunyi / Nonaktif</option>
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
