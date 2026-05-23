@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-wallet text-primary"></i> Pengeluaran Operasional</h1>
        <a href="{{ route('admin.expenses.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Catat Biaya Pengeluaran
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <form action="{{ route('admin.expenses.index') }}" method="GET" class="row">
                <div class="col-md-5 mb-2">
                    <input type="text" name="search" class="form-control" placeholder="Cari keterangan..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4 mb-2">
                    <select name="type" class="form-control">
                        <option value="">-- Semua Kategori --</option>
                        <option value="bensin" {{ request('type') == 'bensin' ? 'selected' : '' }}>Bensin / BBM</option>
                        <option value="servis" {{ request('type') == 'servis' ? 'selected' : '' }}>Servis / Bengkel</option>
                        <option value="pajak" {{ request('type') == 'pajak' ? 'selected' : '' }}>Pajak STNK</option>
                        <option value="gaji" {{ request('type') == 'gaji' ? 'selected' : '' }}>Gaji Driver / Karyawan</option>
                        <option value="cuci kendaraan" {{ request('type') == 'cuci kendaraan' ? 'selected' : '' }}>Cuci Mobil</option>
                        <option value="parkir" {{ request('type') == 'parkir' ? 'selected' : '' }}>Parkir / Tol</option>
                        <option value="lain-lain" {{ request('type') == 'lain-lain' ? 'selected' : '' }}>Lain-Lain</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <button type="submit" class="btn btn-primary btn-block">Filter</button>
                </div>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-items-center mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Tanggal Catat</th>
                            <th>Kategori Biaya</th>
                            <th>Deskripsi / Keterangan</th>
                            <th>Jumlah Pengeluaran</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $expense)
                        <tr>
                            <td>{{ $expense->date ? $expense->date->format('d M Y') : '' }}</td>
                            <td>
                                @if($expense->type == 'servis')
                                    <span class="badge badge-warning">Servis</span>
                                @elseif($expense->type == 'gaji')
                                    <span class="badge badge-info">Gaji</span>
                                @elseif($expense->type == 'bensin')
                                    <span class="badge badge-success">Bensin</span>
                                @else
                                    <span class="badge badge-secondary">{{ $expense->type }}</span>
                                @endif
                            </td>
                            <td>{{ $expense->description }}</td>
                            <td><strong class="text-danger">Rp {{ number_format($expense->amount, 2) }}</strong></td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.expenses.edit', $expense->id) }}" class="btn btn-info btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.expenses.destroy', $expense->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus catatan biaya ini?')">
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
                            <td colspan="5" class="text-center text-muted py-4">Belum ada catatan pengeluaran operasional.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">
                {{ $expenses->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
