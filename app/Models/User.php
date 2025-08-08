<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\DatabaseNotification;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name', 
        'email', 
        'password', 
        'avatar',
        'last_login_at', 
        'phone', 
        'address', 
        'role' // Simple role column (backwards compatible)
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_login_at' => 'datetime',
    ];

    /* ======================
       ROLE MANAGEMENT
       ====================== */
    
    /**
     * Check if user has a specific role (using simple role column)
     */
    public function isAdmin(): bool       { return $this->role === 'admin'; }
    public function isPharmacist(): bool  { return $this->role === 'pharmacist'; }
    public function isCustomer(): bool    { return $this->role === 'customer'; }

    /**
     * Many-to-many relationship with Role model
     * (For more complex permission systems)
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    /**
     * Check if user has a specific role
     * Works with both simple role column and many-to-many roles
     * 
     * @param string|array $role Role name or array of role names
     * @return bool
     */
    public function hasRole($role): bool
    {
        // Check simple role column first
        if (is_string($role) && $this->role === $role) {
            return true;
        }

        // Check many-to-many roles
        if (is_string($role)) {
            return $this->roles->contains('name', $role);
        }

        // Check for array of roles
        if (is_array($role)) {
            return (bool) $this->roles->whereIn('name', $role)->count();
        }

        return false;
    }

    /**
     * Assign a role to the user
     * 
     * @param string|Role $role Role name or Role model instance
     */
    public function assignRole($role): void
    {
        // If using simple role column
        if (is_string($role)) {
            $this->update(['role' => $role]);
        }

        // If using many-to-many roles
        if (is_string($role)) {
            $role = Role::firstOrCreate(['name' => $role]);
        }
        
        $this->roles()->syncWithoutDetaching($role);
    }

    /* ======================
       RELATIONSHIPS
       ====================== */
    
    // Medical relationships
    public function prescriptions()  { return $this->hasMany(Prescription::class); }
    public function healthRecords()  { return $this->hasMany(HealthRecord::class); }
    public function reminders()      { return $this->hasMany(Reminder::class); }

    // Order relationships
    public function orders()         { return $this->hasMany(Order::class); }
    
    // Activity tracking
    public function activities()     { return $this->hasMany(UserActivity::class)->latest(); }
    
    // Favorites system
    public function favorites()      { return $this->belongsToMany(Medication::class, 'favorites')->withTimestamps(); }
    
    // Content relationships
    public function comments()       { return $this->hasMany(Comment::class); }
    public function taggedItems()    { return $this->morphedByMany(Taggable::class, 'taggable'); }

    /* ======================
       NOTIFICATIONS
       ====================== */
    public function notifications()
    { 
        return $this->morphMany(DatabaseNotification::class, 'notifiable')->latest(); 
    }
    
    public function unreadNotifications()
    { 
        return $this->notifications()->whereNull('read_at'); 
    }

    /* ======================
       ACCESSORS
       ====================== */
    
    /**
     * Get count of unread notifications
     */
    public function getUnreadNotificationsCountAttribute(): int
    {
        return $this->unreadNotifications()->count();
    }

    /**
     * Get count of current active orders
     */
    public function getCurrentOrdersCountAttribute(): int
    {
        return $this->orders()
            ->whereIn('status', ['processing', 'shipped', 'out_for_delivery'])
            ->count();
    }

    /**
     * Get count of active prescriptions
     */
    public function getActivePrescriptionsCountAttribute(): int
    {
        return $this->prescriptions()
            ->where('status', 'active')
            ->where('expiry_date', '>=', now())
            ->count();
    }

    /**
     * Get count of pending refill reminders
     */
    public function getRefillRemindersCountAttribute(): int
    {
        return $this->reminders()
            ->where('status', 'active')
            ->where('next_reminder_at', '<=', now())
            ->count();
    }

    /* ======================
       HELPER METHODS
       ====================== */
    
    /**
     * Get the user's primary role (for display purposes)
     */
    public function getPrimaryRoleAttribute(): string
    {
        return $this->role ?? $this->roles->first()->name ?? 'customer';
    }

    /**
     * Check if user has any of the given roles
     * 
     * @param array $roles Array of role names
     * @return bool
     */
    public function hasAnyRole(array $roles): bool
    {
        return $this->hasRole($roles) || (bool) array_intersect($roles, [$this->role]);
    }
}