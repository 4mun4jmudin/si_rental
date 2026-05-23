<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nik',
        'phone',
        'address',
        'ktp_image',
        'sim_image',
        'is_blacklisted',
        'late_count',
        'rating',
    ];

    protected $casts = [
        'is_blacklisted' => 'boolean',
        'late_count' => 'integer',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Otomatis mengupdate status rating pelanggan berdasarkan jumlah keterlambatan
     */
    public function updateRating()
    {
        if ($this->late_count >= 5) {
            $this->rating = 'risiko tinggi';
        } elseif ($this->late_count >= 2) {
            $this->rating = 'normal';
        } else {
            $this->rating = 'baik';
        }
        $this->save();
    }
}
