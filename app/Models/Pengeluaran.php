<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    use HasFactory;

    protected $table = 'pengeluaran';
    protected $fillable = [
        'nama_pengeluaran',
        'besar_harga',
        'petugas',
        'tanggal',
        'keterangan'
    ];

    protected $dates = ['tanggal'];
}
