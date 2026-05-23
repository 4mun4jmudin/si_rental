<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'activity',
        'details',
        'created_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Catat log aktivitas baru ke database
     */
    public static function log($activity, $details = null)
    {
        return self::create([
            'user_id' => auth()->id(),
            'activity' => $activity,
            'details' => $details,
            'created_at' => now(),
        ]);
    }
}
