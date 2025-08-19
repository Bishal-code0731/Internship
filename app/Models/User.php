<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\DatabaseNotification;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;
    use HasRoles {
        HasRoles::hasRole as traitHasRole;
        HasRoles::assignRole as traitAssignRole;
    }

    protected $guard_name = 'web';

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

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_login_at' => 'datetime',
    ];

    protected $appends = [
        'unread_notifications_count',
        'current_orders_count',
        'active_prescriptions_count',
        'refill_reminders_count',
        'primary_role',
        'initials'
    ];

    /* ======================
       ROLE MANAGEMENT
       ====================== */

    public function hasRole($roles, $guard = null): bool
    {
        // Check simple role column first
        if (is_string($roles) && isset($this->role)) {
            return $this->role === $roles;
        }

        // Check array of roles against simple role
        if (is_array($roles) && isset($this->role) && in_array($this->role, $roles)) {
            return true;
        }

        // Fall back to Spatie's implementation
        return $this->traitHasRole($roles, $guard);
    }

    public function assignRole($role)
    {
        // Handle simple role column
        if (is_string($role) && property_exists($this, 'role')) {
            $this->attributes['role'] = $role;
            $this->save();
        }

        // Always assign Spatie role
        return $this->traitAssignRole($role);
    }

    public function hasPermissionTo($permission, $guardName = null): bool
    {
        return true;
    }

    /* ======================
       RELATIONSHIPS
       ====================== */
    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function healthRecords()
    {
        return $this->hasMany(HealthRecord::class);
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function activities()
    {
        return $this->hasMany(UserActivity::class)->latest();
    }

    public function favorites()
    {
        return $this->belongsToMany(Medication::class, 'favorites')->withTimestamps();
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function notifications()
    {
        return $this->morphMany(DatabaseNotification::class, 'notifiable')->latest();
    }

    /* ======================
       SCOPES
       ====================== */
    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin')
            ->orWhereHas('roles', function($q) {
                $q->where('name', 'admin');
            });
    }

    public function scopePharmacists($query)
    {
        return $query->where('role', 'pharmacist')
            ->orWhereHas('roles', function($q) {
                $q->where('name', 'pharmacist');
            });
    }

    /* ======================
       ACCESSORS
       ====================== */
    public function getUnreadNotificationsCountAttribute(): int
    {
        return $this->unreadNotifications()->count();
    }

    public function getCurrentOrdersCountAttribute(): int
    {
        return $this->orders()
            ->whereIn('status', ['processing', 'shipped', 'out_for_delivery'])
            ->count();
    }

    public function getActivePrescriptionsCountAttribute(): int
    {
        return $this->prescriptions()
            ->where('status', 'active')
            ->where('expiry_date', '>=', now())
            ->count();
    }

    public function getRefillRemindersCountAttribute(): int
    {
        return $this->reminders()
            ->where('status', 'active')
            ->where('next_reminder_at', '<=', now())
            ->count();
    }

    public function getPrimaryRoleAttribute(): string
    {
        return $this->role ?? $this->roles->first()->name ?? 'customer';
    }

    public function getInitialsAttribute(): string
    {
        $names = explode(' ', $this->name);
        $initials = '';
        
        foreach ($names as $name) {
            $initials .= strtoupper(substr($name, 0, 1));
            if (strlen($initials) >= 2) break;
        }
        
        return $initials ?: 'US';
    }

    /* ======================
       HELPER METHODS
       ====================== */
    public function unreadNotifications()
    {
        return $this->notifications()->whereNull('read_at');
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isPharmacist(): bool
    {
        return $this->hasRole('pharmacist');
    }

    public function isCustomer(): bool
    {
        return $this->hasRole('customer');
    }

    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::needsRehash($value) 
            ? Hash::make($value) 
            : $value;
    }
}