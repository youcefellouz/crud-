<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class book extends Model
{
    protected $fillable = ['title', 'isbn', 'author_id', 'publication_date', 'category_id', 'available_copies'];

    function author(){
        return $this->belongsTo(author::class);
    }
    function category(){
        return $this->belongsTo(category::class);
    }
    function loans(){
        return $this->hasMany(loan::class);
    }
    

}
