<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class category extends Model
{
    protected $fillable = ['name', 'description'];

    function books(){
        return $this->hasMany(book::class);
    }
}
