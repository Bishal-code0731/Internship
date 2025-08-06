<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\DatabaseNotification;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'last_login_at',
        'phone',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_login_at' => 'datetime',
    ];

     // ENHANCEMENT: Add polymorphic comments relationship
    public function comments()
    {
        /**
         * A user can have comments on various commentable models
         * Uses polymorphic relationship via Comment model
         */
        return $this->hasMany(Comment::class);
    }

    // ENHANCEMENT: Add morphToMany for tags
    public function taggedItems()
    {
        /**
         * Get all taggable items belonging to this user
         * Uses polymorphic many-to-many through Taggable pivot
         */
        return $this->morphedByMany(Taggable::class, 'taggable');
    }

    // Relationships
    public function orders()
    {
        return $this->hasMany(\App\Models\Order::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(\App\Models\Prescription::class);
    }

    public function favorites()
    {
        return $this->belongsToMany(\App\Models\Medication::class, 'favorites')
            ->withTimestamps();
    }

    public function healthRecords()
    {
        return $this->hasMany(\App\Models\HealthRecord::class);
    }

    public function activities()
    {
        return $this->hasMany(\App\Models\UserActivity::class)->latest();
    }

    public function reminders()
    {
        return $this->hasMany(\App\Models\Reminder::class);
    }

    // Notification relationships
    public function notifications()
    {
        return $this->morphMany(DatabaseNotification::class, 'notifiable')
            ->orderBy('created_at', 'desc');
    }

    public function unreadNotifications()
    {
        return $this->notifications()->whereNull('read_at');
    }

    // Attribute Accessors
    public function getUnreadNotificationsCountAttribute()
    {
        return $this->unreadNotifications()->count();
    }

    public function getCurrentOrdersCountAttribute()
    {
        return $this->orders()->whereIn('status', ['processing', 'shipped', 'out_for_delivery'])->count();
    }

    public function getActivePrescriptionsCountAttribute()
    {
        return $this->prescriptions()
            ->where('status', 'active')
            ->where('expiry_date', '>=', now())
            ->count();
    }

    public function getRefillRemindersCountAttribute()
    {
        return $this->reminders()
            ->where('status', 'active')
            ->where('next_reminder_at', '<=', now())
            ->count();
    }
}