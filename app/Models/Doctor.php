<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'specialization',
        'license_number',
        'phone',
        'email',
        'hospital'
    ];

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    //Add value-based scope
    public function scopeWithinTotal($query, $amount)
    {
        return $query->where('total_amount', '>=', $amount);
    }

    //Add relationship count scope

    public function scopeHasItems($query, $count)
    {
        return $query->has('items', '>=', $count);
        
    }
}