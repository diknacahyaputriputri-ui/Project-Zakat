<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penyaluran extends Model
{
    use HasFactory;

    protected $table = 'penyaluran';

    protected $fillable = [
        'mustahiq_id',
        'nama_petugas',
        'wilayah_penyaluran',
        'jumlah_mustahiq',
        'isi_amplop',
        'jumlah_zakat_fitrah',
        'jumlah_zakat_maal',
        'jumlah_infaq_shodaqoh',
        'jumlah_fidyah',
        'jumlah_wakaf_tunai',
        'total',            // kolom total
        'tanggal',
        'keterangan',
    ];

    public function mustahiq()
    {
        return $this->belongsTo(Mustahiq::class);
    }
}
