<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    protected $primaryKey = 'songid'; // Your custom primary key
    
    // ADD THIS LINE TO FIX THE ERROR
    public $timestamps = false; 

    protected $fillable = [
        'songtitle',
        'songartist',
        'songgenre'
    ];
}