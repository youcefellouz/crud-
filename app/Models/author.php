<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class author extends Model
{
    protected $fillable = ['name', 'email', 'bio'];

     public function books(){
        return $this->hasMany(book::class); 
    }
}

