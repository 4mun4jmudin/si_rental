<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_id',
        'nama_dokumen',
        'nomor_dokumen',
        'tanggal_terbit',
        'tanggal_kadaluarsa',
        'file_dokumen',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_terbit' => 'date',
        'tanggal_kadaluarsa' => 'date',
    ];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}
