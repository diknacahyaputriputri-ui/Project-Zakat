<?php

namespace App\Exports;

use App\Models\Muzaki;
use App\Models\Mustahiq;
use App\Models\Penyaluran;
use App\Models\Pengeluaran;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/*
|--------------------------------------------------------------------------
| EXPORT UTAMA (MULTI SHEET)
|--------------------------------------------------------------------------
*/
class AllDataExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new MuzakiSheet(),
            new MustahiqSheet(),
            new PenyaluranSheet(),
            new PengeluaranSheet(),
        ];
    }
}

/*
|--------------------------------------------------------------------------
| BASE STYLE (BIAR HEADER JADI TABEL)
|--------------------------------------------------------------------------
*/
trait TableStyle
{
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}

/*
|--------------------------------------------------------------------------
| SHEET MUZAKI
|--------------------------------------------------------------------------
*/
class MuzakiSheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    use TableStyle;

    public function collection()
    {
        return Muzaki::select(
            'id',
            'nama',
            'alamat',
            'jenis_zakat',
            'jumlah_uang',
            'jumlah_beras_liter',
            'tanggal'
        )->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama',
            'Alamat',
            'Jenis Zakat',
            'Jumlah Uang',
            'Jumlah Beras/Liter',
            'Tanggal',
        ];
    }

    public function title(): string
    {
        return 'Muzaki';
    }
}

/*
|--------------------------------------------------------------------------
| SHEET MUSTAHIQ
|--------------------------------------------------------------------------
*/
class MustahiqSheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    use TableStyle;

    public function collection()
    {
        return Mustahiq::select(
            'id',
            'nama',
            'alamat',
            'kategori'
        )->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama',
            'Alamat',
            'Kategori',
        ];
    }

    public function title(): string
    {
        return 'Mustahiq';
    }
}

/*
|--------------------------------------------------------------------------
| SHEET PENYALURAN
|--------------------------------------------------------------------------
*/
class PenyaluranSheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    use TableStyle;

    public function collection()
    {
        return Penyaluran::select(
            'id',
            'nama_petugas',
            'wilayah_penyaluran',
            'total',
            'isi_amplop',
            'tanggal'
        )->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Petugas',
            'Wilayah',
            'Total',
            'Isi Amplop',
            'Tanggal',
        ];
    }

    public function title(): string
    {
        return 'Penyaluran';
    }
}

/*
|--------------------------------------------------------------------------
| SHEET PENGELUARAN
|--------------------------------------------------------------------------
*/
class PengeluaranSheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    use TableStyle;

    public function collection()
    {
        return Pengeluaran::select(
            'id',
            'nama_pengeluaran',
            'besar_harga',
            'tanggal'
        )->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Pengeluaran',
            'Besar Harga',
            'Tanggal',
        ];
    }

    public function title(): string
    {
        return 'Pengeluaran';
    }
}