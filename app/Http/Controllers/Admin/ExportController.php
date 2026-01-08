<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\AllDataExport;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function exportAll()
    {
        return Excel::download(
            new AllDataExport(),
            'data-zakat.xlsx'
        );
    }
}