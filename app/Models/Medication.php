<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medication extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'generic_name',
        'manufacturer',
        'form',
        'strength',
        'category',
        'price',
        'stock',
        'description',
        'image'
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function favorites()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }

    public function prescriptionItems()
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    //Add polymorphic comments
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
    //add tags relationship
    public function tags()
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

}