@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-file-alt text-primary"></i> Dokumen Kendaraan</h1>
        <a href="{{ route('admin.car_documents.create') }}" class="btn btn-primary btn-sm shadow-sm rounded-pill px-3">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Dokumen Baru
        </a>
    </div>

    <!-- Alert Message -->
    @if(session('message'))
        <div class="alert alert-{{ session('alert-type') ?? 'success' }} alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow-sm border-0 rounded-2xl overflow-hidden mb-4">
        <div class="card-header bg-white py-3">
            <form action="{{ route('admin.car_documents.index') }}" method="GET" class="row">
                <div class="col-md-6 mb-2">
                    <input type="text" name="search" class="form-control rounded-pill" placeholder="Cari nama/no dokumen atau plat nomor..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4 mb-2">
                    <select name="status" class="form-control rounded-pill">
                        <option value="">-- Semua Status --</option>
                        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-primary btn-block rounded-pill">Cari</button>
                </div>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-items-center mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Armada Mobil</th>
                            <th>Nama Dokumen</th>
                            <th>Nomor Dokumen</th>
                            <th>Tanggal Terbit</th>
                            <th>Tanggal Kadaluarsa</th>
                            <th>Scan File</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($documents as $document)
                        <tr>
                            <td>
                                <strong>{{ $document->car->nama_mobil ?? 'N/A' }}</strong> <br>
                                <span class="badge badge-dark text-xs rounded-pill px-2">{{ $document->car->plat_nomor ?? '' }}</span>
                            </td>
                            <td><span class="font-weight-bold text-gray-800">{{ $document->nama_dokumen }}</span></td>
                            <td><code>{{ $document->nomor_dokumen }}</code></td>
                            <td>{{ $document->tanggal_terbit ? $document->tanggal_terbit->format('d M Y') : '-' }}</td>
                            <td>
                                @if($document->tanggal_kadaluarsa)
                                    <span class="{{ $document->status == 'expired' ? 'text-danger font-weight-bold' : 'text-success' }}">
                                        {{ $document->tanggal_kadaluarsa->format('d M Y') }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($document->file_dokumen)
                                    <a href="{{ asset('storage/' . $document->file_dokumen) }}" target="_blank" class="btn btn-xs btn-outline-primary rounded-pill px-2">
                                        <i class="fas fa-file-download"></i> Lihat File
                                    </a>
                                @else
                                    <span class="text-xs text-muted">Tidak Ada</span>
                                @endif
                            </td>
                            <td>
                                @if($document->status == 'aktif')
                                    <span class="badge badge-success rounded-pill px-3 py-1 text-xs">Aktif</span>
                                @else
                                    <span class="badge badge-danger rounded-pill px-3 py-1 text-xs">Expired</span>
                                @endif
                            </td>
                            <td>
                                <span class="text-xs text-muted">{{ Str::limit($document->keterangan, 30) ?: '-' }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.car_documents.edit', $document->id) }}" class="btn btn-warning btn-sm rounded-circle" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.car_documents.destroy', $document->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus dokumen ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm rounded-circle" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5">
                                <i class="fas fa-folder-open fa-3x mb-3 text-gray-300"></i> <br>
                                Belum ada dokumen kendaraan terdaftar.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white border-0 py-3">
                {{ $documents->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
