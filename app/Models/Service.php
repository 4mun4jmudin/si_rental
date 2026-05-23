<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_id',
        'service_type',
        'service_date',
        'cost',
        'description',
        'invoice_image',
        'next_service_date',
    ];

    protected $casts = [
        'cost' => 'decimal:2',
        'service_date' => 'date',
        'next_service_date' => 'date',
    ];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}
