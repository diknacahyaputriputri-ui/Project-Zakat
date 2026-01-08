<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Muzaki extends Model
{
    use HasFactory;

    protected $table = 'muzaki';

    protected $fillable = [
        'nik',
        'nama',
        'alamat',
        'jenis_zakat',
        'jumlah_uang',
        'jumlah_beras_liter',
        'tanggal',
    ];

public function scans()
{
    return $this->hasMany(MuzakiScan::class);
}

public function kwitansi()
{
    return $this->hasMany(MuzakiKwitansi::class);
}
public function latestKwitansi()
{
    return $this->hasOne(MuzakiKwitansi::class)->latestOfMany();
}
    protected $casts = [
        'tanggal' => 'date',
    ];
}
