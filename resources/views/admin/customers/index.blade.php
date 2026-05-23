@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-users text-primary"></i> Data Pelanggan</h1>
        <a href="{{ route('admin.customers.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Pelanggan
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <form action="{{ route('admin.customers.index') }}" method="GET" class="row">
                <div class="col-md-4 mb-2">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama, NIK, atau HP..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3 mb-2">
                    <select name="rating" class="form-control">
                        <option value="">-- Semua Rating --</option>
                        <option value="baik" {{ request('rating') == 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="normal" {{ request('rating') == 'normal' ? 'selected' : '' }}>Normal</option>
                        <option value="risiko tinggi" {{ request('rating') == 'risiko tinggi' ? 'selected' : '' }}>Risiko Tinggi</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <select name="blacklist" class="form-control">
                        <option value="">-- Semua Status --</option>
                        <option value="0" {{ request('blacklist') === '0' ? 'selected' : '' }}>Aktif</option>
                        <option value="1" {{ request('blacklist') === '1' ? 'selected' : '' }}>Blacklist</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-primary btn-block">Filter</button>
                </div>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-items-center mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Nama</th>
                            <th>NIK</th>
                            <th>No HP</th>
                            <th>Keterlambatan</th>
                            <th>Rating</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $customer)
                        <tr>
                            <td>
                                <a href="{{ route('admin.customers.show', $customer->id) }}" class="font-weight-bold">{{ $customer->name }}</a>
                            </td>
                            <td>{{ $customer->nik }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td><span class="badge badge-warning">{{ $customer->late_count }} Kali Telat</span></td>
                            <td>
                                @if($customer->rating == 'baik')
                                    <span class="badge badge-success">Baik</span>
                                @elseif($customer->rating == 'normal')
                                    <span class="badge badge-info">Normal</span>
                                @else
                                    <span class="badge badge-danger">Risiko Tinggi</span>
                                @endif
                            </td>
                            <td>
                                @if($customer->is_blacklisted)
                                    <span class="badge badge-danger">Blacklisted</span>
                                @else
                                    <span class="badge badge-success">Aktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.customers.edit', $customer->id) }}" class="btn btn-info btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.customers.blacklist', $customer->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-warning btn-sm" title="{{ $customer->is_blacklisted ? 'Whitelist' : 'Blacklist' }}">
                                            <i class="fas {{ $customer->is_blacklisted ? 'fa-user-check' : 'fa-user-slash' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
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
                            <td colspan="7" class="text-center text-muted py-4">Belum ada pelanggan terdaftar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">
                {{ $customers->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
