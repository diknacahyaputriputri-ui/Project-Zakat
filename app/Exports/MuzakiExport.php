<?php

namespace App\Exports;

use App\Models\Muzaki;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MuzakiExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Muzaki::select('id','nama','jenis_zakat','jumlah_uang','jumlah_beras_liter','tanggal')->get();
    }

    public function headings(): array
    {
        return ['ID','Nama','Jenis Zakat','Jumlah Uang','Jumlah Beras (L)','Tanggal'];
    }
}
