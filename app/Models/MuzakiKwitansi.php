<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MuzakiKwitansi extends Model
{
    protected $table = 'muzaki_kwitansi';

    protected $fillable = [
        'muzaki_id',
        'kwitansi_no',
        'kwitansi_file',
        'jumlah_pembayaran',
        'tanggal',
    ];

    public function muzaki()
    {
        return $this->belongsTo(Muzaki::class);
    }
}
