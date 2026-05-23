@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-history text-primary"></i> Log Aktivitas Admin</h1>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-items-center mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Waktu Aktivitas</th>
                            <th>Admin Pengguna</th>
                            <th>Aktivitas Kategori</th>
                            <th>Detail Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at ? \Carbon\Carbon::parse($log->created_at)->format('d M Y H:i:s') : '-' }}</td>
                            <td><strong>{{ $log->user->name ?? 'System' }}</strong></td>
                            <td>
                                @if(Str::startsWith($log->activity, 'CREATE'))
                                    <span class="badge badge-success p-2">{{ $log->activity }}</span>
                                @elseif(Str::startsWith($log->activity, 'DELETE'))
                                    <span class="badge badge-danger p-2">{{ $log->activity }}</span>
                                @elseif(Str::startsWith($log->activity, 'UPDATE'))
                                    <span class="badge badge-info p-2">{{ $log->activity }}</span>
                                @else
                                    <span class="badge badge-secondary p-2">{{ $log->activity }}</span>
                                @endif
                            </td>
                            <td>{{ $log->details }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada catatan aktivitas admin terdaftar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
