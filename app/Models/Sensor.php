<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sensor extends Model{
    
    use HasFactory;
    protected $guarded = ['id'];
    
    public function location(){
        return $this->belongsTo(Location::class);
    }

    protected $casts = ['datetime' => 'datetime'];
}
