<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penyaluran;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ==========================
        // REKAP HARIAN PENYALURAN
        // ==========================
        $rekap_harian = Penyaluran::select(
                'tanggal',
                DB::raw('SUM(jumlah_mustahiq) AS total_mustahiq'),
                DB::raw('SUM(jumlah_zakat_fitrah) AS total_zakat_fitrah'),
                DB::raw('SUM(jumlah_zakat_maal) AS total_zakat_maal'),
                DB::raw('SUM(jumlah_infaq_shodaqoh) AS total_infaq_shodaqoh'),
                DB::raw('SUM(jumlah_fidyah) AS total_fidyah'),
                DB::raw('SUM(jumlah_wakaf_tunai) AS total_wakaf_tunai'),
                DB::raw('SUM(total) AS total_uang')
            )
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'asc')
            ->get();

        // ==========================
        // TOTAL KESELURUHAN
        // ==========================
        $total_mustahiq = $rekap_harian->sum('total_mustahiq');
        $total_zakat_fitrah = $rekap_harian->sum('total_zakat_fitrah');
        $total_zakat_maal = $rekap_harian->sum('total_zakat_maal');
        $total_infaq_shodaqoh = $rekap_harian->sum('total_infaq_shodaqoh');
        $total_fidyah = $rekap_harian->sum('total_fidyah');
        $total_wakaf_tunai = $rekap_harian->sum('total_wakaf_tunai');
        $total_uang = $rekap_harian->sum('total_uang');

        return view('admin.dashboard', compact(
            'rekap_harian',
            'total_mustahiq',
            'total_zakat_fitrah',
            'total_zakat_maal',
            'total_infaq_shodaqoh',
            'total_fidyah',
            'total_wakaf_tunai',
            'total_uang'
        ));
    }
}
