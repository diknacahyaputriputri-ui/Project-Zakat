<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mustahiq extends Model
{
    use HasFactory;

    protected $table = 'mustahiq';

    protected $fillable = [
        'nama',
        'kategori',
        'alamat',
    ];
    
}