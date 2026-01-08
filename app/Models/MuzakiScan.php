<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MuzakiScan extends Model
{
    protected $table = 'muzaki_scans';

    protected $fillable = [
        'muzaki_id',
        'scan_file',
        'scan_text',
    ];

    public function muzaki()
    {
        return $this->belongsTo(Muzaki::class);
    }
}
