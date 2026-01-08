<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Muzaki;
use App\Models\User;
use App\Notifications\NewMuzakiNotification;
use Illuminate\Support\Facades\Notification;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MuzakiExport;
use App\Models\MuzakiKwitansi;

class MuzakiController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $muzakis = Muzaki::when($q, fn($qry) => $qry->where('nama','like',"%{$q}%"))
                         ->latest()->paginate(15);

        return view('admin.muzaki.index', compact('muzakis','q'));
    }

    public function create()
    {
        return view('admin.muzaki.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nik' => 'required|digits:16|unique:muzaki,nik',
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'jenis_zakat' => 'required|string',
            'jumlah_uang' => 'nullable|numeric',
            'jumlah_beras_liter' => 'nullable|numeric',
            'tanggal' => 'required|date',
        ], [
            'nik.required' => 'NIK wajib diisi',
            'nik.digits' => 'NIK harus 16 digit angka',
            'nik.unique' => 'NIK sudah terdaftar',
        ]);
        
        $muzaki = Muzaki::create($validatedData);

        // Generate kwitansi otomatis
        $kwNo = $this->generateKwitansiNumber();

        MuzakiKwitansi::create([
            'muzaki_id' => $muzaki->id,
            'kwitansi_no' => $kwNo,
        ]);

        return redirect()->route('admin.muzaki.index')
            ->with('success', 'Muzaki berhasil ditambahkan & kwitansi otomatis dibuat.');
    }

    public function show(Muzaki $muzaki)
    {
        return view('admin.muzaki.show', compact('muzaki'));
    }

    public function edit(Muzaki $muzaki)
    {
        return view('admin.muzaki.edit', compact('muzaki'));
    }

    public function update(Request $request, Muzaki $muzaki)
    {
        $data = $request->validate([
            'nik' => 'required|digits:16|unique:muzaki,nik,'.$muzaki->id,
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'jenis_zakat' => 'required|in:fitrah,mal,infak,sedekah',
            'jumlah_uang' => 'nullable|numeric',
            'jumlah_beras_liter' => 'nullable|numeric',
            'tanggal' => 'required|date',
        ]);

        $muzaki->update($data);
        return redirect()->route('admin.muzaki.index')->with('success','Data muzaki diperbarui.');
    }

    public function destroy(Muzaki $muzaki)
    {
        $muzaki->delete();
        return back()->with('success','Data muzaki dihapus.');
    }

    // Export PDF
    public function exportPdf()
    {
        $muzakis = Muzaki::latest()->get();
        $pdf = Pdf::loadView('admin.muzaki.pdf', compact('muzakis'));
        return $pdf->download('muzaki-'.now()->format('Ymd').'.pdf');
    }

    // Export Excel
    public function exportExcel()
    {
        return Excel::download(new MuzakiExport, 'muzaki-'.now()->format('Ymd').'.xlsx');
    }
    private function generateKwitansiNumber()
    {
        // Tahun hijriah sederhana
        $hijri = date('Y') - 579; 
        $hijriText = $hijri . "H";

        // Cek kwitansi terakhir tahun ini
        $last = MuzakiKwitansi::where('kwitansi_no', 'like', "%/MBR/{$hijriText}")
            ->orderBy('id', 'desc')
            ->first();

        if ($last) {
            $parts = explode('/', $last->kwitansi_no);
            $num = intval($parts[0]) + 1;
            $newNum = str_pad($num, 3, '0', STR_PAD_LEFT);
        } else {
            $newNum = '001';
        }

        return "{$newNum}/MBR/{$hijriText}";
    }

}
