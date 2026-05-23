<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Booking extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'dp' => 'decimal:2',
        'diskon' => 'decimal:2',
        'total_price' => 'decimal:2',
        'final_total' => 'decimal:2',
        'denda_telat_akhir' => 'decimal:2',
        'denda_kerusakan_akhir' => 'decimal:2',
        'denda_total' => 'decimal:2',
        'duration_days' => 'integer',
        'kilometer_awal' => 'integer',
        'kilometer_akhir' => 'integer',
    ];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Hitung total biaya sewa dasar (lama hari * harga sewa mobil + biaya sopir jika ada)
     */
    public function calculateTotalPrice()
    {
        if (!$this->start_date || !$this->end_date || !$this->car) {
            return 0;
        }

        $start = Carbon::parse($this->start_date);
        $end = Carbon::parse($this->end_date);
        
        // Minimal sewa 1 hari
        $days = $start->diffInDays($end);
        if ($days <= 0) {
            $days = 1;
        }
        
        $this->duration_days = $days;
        
        $carPrice = $this->car->price;
        $driverRate = 0;
        
        if ($this->type === 'dengan sopir' && $this->driver) {
            $driverRate = $this->driver->daily_rate;
        }

        $this->total_price = ($carPrice + $driverRate) * $days;
        $this->final_total = $this->total_price - $this->diskon + $this->denda_total;
        
        return $this->total_price;
    }

    /**
     * Menghitung denda keterlambatan jika dikembalikan lewat tanggal end_date
     */
    public function calculateLateFine($returnDate)
    {
        if (!$this->end_date || !$this->car) {
            return 0;
        }

        $end = Carbon::parse($this->end_date)->startOfDay();
        $returned = Carbon::parse($returnDate)->startOfDay();

        if ($returned->gt($end)) {
            $lateDays = $returned->diffInDays($end);
            $this->denda_telat_akhir = $lateDays * $this->car->denda_telat;
            $this->denda_total = $this->denda_telat_akhir + $this->denda_kerusakan_akhir;
            
            // Catat keterlambatan di model pelanggan
            if ($this->customer) {
                $this->customer->increment('late_count');
                $this->customer->updateRating();
            }
        } else {
            $this->denda_telat_akhir = 0;
            $this->denda_total = $this->denda_telat_akhir + $this->denda_kerusakan_akhir;
        }

        $this->final_total = $this->total_price - $this->diskon + $this->denda_total;
        return $this->denda_telat_akhir;
    }
}
