<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class loan extends Model
{
    protected $fillable = ['book_id', 'borrower_name', 'borrow_date', 'return_date', 'status'];

    function book(){
        return $this->belongsTo(book::class); 
    }
}
