<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'medication_id',
        'prescription_item_id',
        'reminder_time',
        'frequency',
        'status',
        'next_reminder_at'
    ];

    protected $casts = [
        'reminder_time' => 'datetime',
        'next_reminder_at' => 'datetime',
    ];

    // Status Constants
    const STATUS_ACTIVE = 'active';
    const STATUS_COMPLETED = 'completed';
    const STATUS_SNOOZED = 'snoozed';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function medication()
    {
        return $this->belongsTo(Medication::class);
    }

    public function prescriptionItem()
    {
        return $this->belongsTo(PrescriptionItem::class);
    }

    public function scopeNeedsRefill($query)
    {
        return $query->where('status', self::STATUS_ACTIVE)
                    ->where('next_reminder_at', '<=', now());
    }
}