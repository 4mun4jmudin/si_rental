<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'price' => 'decimal:2',
        'denda_telat' => 'decimal:2',
        'tahun' => 'integer',
        'tanggal_pajak' => 'date',
    ];

    public function type()
    {
        return $this->belongsTo(Type::class, 'type_id');
    }

    public function galleries()
    {
        return $this->hasMany(CarGallery::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function documents()
    {
        return $this->hasMany(CarDocument::class);
    }

    /**
     * Get cover image of the car, fallback to main image or default image
     */
    public function getCoverImage()
    {
        $cover = $this->galleries()->where('is_cover', true)->first();
        if ($cover) {
            return asset('storage/' . $cover->image);
        }
        
        if ($this->image) {
            return asset($this->image);
        }

        return asset('images/default-car.png');
    }
}
