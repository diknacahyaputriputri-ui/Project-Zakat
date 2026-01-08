<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rekap extends Model
{
    use HasFactory;

    protected $table = 'rekap_harian';
    protected $fillable = [
        'tanggal',
        'total_masuk_uang',
        'total_masuk_beras_liter',
        'total_penyaluran_uang',
        'total_penyaluran_beras_kg'
    ];
    protected $dates = ['tanggal'];
}
