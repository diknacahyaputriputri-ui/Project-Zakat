<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KonversiBeras extends Model
{
    use HasFactory;
    protected $table = 'konversi_beras';
    protected $fillable = [
        'liter',
        'kg'
    ];
}

