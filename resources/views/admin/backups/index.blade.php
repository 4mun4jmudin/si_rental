@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-database text-primary"></i> Pencadangan Database (Backup)</h1>
        <form action="{{ route('admin.backup.run') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-success btn-sm shadow-sm font-weight-bold p-2">
                <i class="fas fa-sync-alt fa-spin"></i> Cadangkan Database Sekarang (Buat Backup)
            </button>
        </form>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-items-center mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Nama Berkas Backup (.sql)</th>
                            <th>Ukuran Berkas</th>
                            <th>Dibuat Pada</th>
                            <th class="text-center">Unduhan / Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($backups as $file)
                        <tr>
                            <td><strong class="text-success"><i class="fas fa-file-code"></i> {{ $file['filename'] }}</strong></td>
                            <td>{{ $file['size'] }}</td>
                            <td>{{ $file['created_at'] }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.backup.download', $file['filename']) }}" class="btn btn-primary btn-sm font-weight-bold">
                                    <i class="fas fa-download"></i> Unduh Berkas
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">Belum ada cadangan database yang dibuat. Silakan klik tombol hijau di atas untuk membuat cadangan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
