<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'description',
        'action_url',
        'ip_address',
        'user_agent'
    ];

    // Activity Types
    const TYPE_ORDER = 'order';
    const TYPE_PRESCRIPTION = 'prescription';
    const TYPE_REMINDER = 'reminder';
    const TYPE_PROFILE = 'profile';

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}