<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function controls(){
        return $this->hasMany(Control::class);
    }

    public function image(){
        return $this->morphOne(Image::class,'imageable');
    }
}
