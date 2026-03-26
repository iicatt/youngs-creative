<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'name', 'email', 'website', 'source', 
        'services', 'description', 'budget', 'timeline'
    ];

    protected $casts = [
        'services' => 'array', // Mengubah JSON dari database menjadi Array di PHP
    ];
}
