@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-images text-primary"></i> Banner Slider Landing Page</h1>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Slider Banner
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-items-center mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Pratinjau Gambar</th>
                            <th>Judul Slider</th>
                            <th>Subjudul</th>
                            <th>Tautan Promosi</th>
                            <th>Status Tampil</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($banners as $banner)
                        <tr>
                            <td>
                                <img src="{{ asset('storage/' . $banner->image) }}" class="rounded border shadow-sm" style="width: 140px; height: 60px; object-fit: cover;">
                            </td>
                            <td><strong>{{ $banner->title ?? '-' }}</strong></td>
                            <td>{{ $banner->subtitle ?? '-' }}</td>
                            <td><code>{{ $banner->link ?? '-' }}</code></td>
                            <td>
                                @if($banner->is_active)
                                    <span class="badge badge-success">Aktif / Tampil</span>
                                @else
                                    <span class="badge badge-danger">Sembunyi</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.banners.edit', $banner->id) }}" class="btn btn-info btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus banner slider ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada banner slider terdaftar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">
                {{ $banners->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
