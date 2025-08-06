<?php 


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model{
    use HasFactory;
    protected $fillable = ['name', 'slug'];
     /**
     * Get all medications tagged with this tag
     */

     public function medications()
     {
        return $this->morphByMany(Medication::class, 'taggable');

     }
     /**
     * Get all health records tagged with this tag
     */

     public function healthRecords()
     {
        return $this->morphByMany(HealthRecord::class, 'taggable');
     }
     }
}