<?php 

namespace App\Models;

class Taggable extends Model
{
    use HasFactory;
    protected $table = 'taggables';
    protected $fillable = ['tag_id', 'taggable_type', 'taggable_id'];
    public function taggable()
    {
        return $this ->morphTO();
    }
}