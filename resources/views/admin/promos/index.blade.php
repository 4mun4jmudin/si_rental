@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-percentage text-primary"></i> Voucher & Promo Diskon</h1>
        <a href="{{ route('admin.promos.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Voucher
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-items-center mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Kode Voucher</th>
                            <th>Nama Promo</th>
                            <th>Tipe Potongan</th>
                            <th>Nilai Diskon</th>
                            <th>Mulai Berlaku</th>
                            <th>Berakhir Pada</th>
                            <th>Status Aktif</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($promos as $promo)
                        <tr>
                            <td><strong class="text-primary">{{ $promo->code }}</strong></td>
                            <td>{{ $promo->name }}</td>
                            <td><span class="badge badge-secondary">{{ strtoupper($promo->discount_type) }}</span></td>
                            <td>
                                @if($promo->discount_type == 'percentage')
                                    <strong>{{ number_format($promo->discount_value, 0) }}%</strong>
                                @else
                                    <strong>Rp {{ number_format($promo->discount_value, 2) }}</strong>
                                @endif
                            </td>
                            <td>{{ $promo->start_date ? $promo->start_date->format('d M Y') : '' }}</td>
                            <td>{{ $promo->end_date ? $promo->end_date->format('d M Y') : '' }}</td>
                            <td>
                                @if($promo->is_active && $promo->end_date->isFuture())
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.promos.edit', $promo->id) }}" class="btn btn-info btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.promos.destroy', $promo->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus voucher ini?')">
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
                            <td colspan="8" class="text-center text-muted py-4">Belum ada voucher diskon terdaftar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">
                {{ $promos->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
