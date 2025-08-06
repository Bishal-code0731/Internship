<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HealthRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'record_type',
        'title',
        'date',
        'description',
        'file_path'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    //Add polymorphic comments
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    // Add tags relationship
    public function tags()
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }
    
}