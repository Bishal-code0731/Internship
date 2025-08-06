<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'doctor_id',
        'prescription_date',
        'expiry_date',
        'notes',
        'status'
    ];

    protected $casts = [
        'prescription_date' => 'date',
        'expiry_date' => 'date',
    ];

    // Status Constants
    const STATUS_ACTIVE = 'active';
    const STATUS_EXPIRED = 'expired';
    const STATUS_USED = 'used';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function items()
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE)
                    ->where('expiry_date', '>=', now());
    }

    //Add dynamic status scope
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }
    //Add upcoming expiry scope
    public function scopeExpiresWithinDays($query, $days)
    {
        return $query->whereBetween('expiry_date',[
            now(),
            now()->addDays($days)

        ]);
    }
}