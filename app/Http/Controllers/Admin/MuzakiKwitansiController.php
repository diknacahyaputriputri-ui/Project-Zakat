<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Muzaki;
use App\Models\MuzakiKwitansi;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MuzakiKwitansiController extends Controller
{
    // show create form (optional: prefill muzaki)
    public function create(int $muzakiId)
    {
        $muzaki = Muzaki::findOrFail($muzakiId);
        return view('admin.kwitansi.create', compact('muzaki'));
    }

    // store kwitansi, auto-generate nomor
    public function store(Request $request)
    {
        $request->validate([
            'muzaki_id' => 'required|exists:muzaki,id',
        ]);

        DB::beginTransaction();
        try {
            $kwitansiNo = $this->generateKwitansiNumber();
            $kw = MuzakiKwitansi::create([
                'muzaki_id' => $request->muzaki_id,
                'kwitansi_no' => $kwitansiNo,
            ]);

            DB::commit();

            return redirect()->route('admin.muzaki.show', $kw->muzaki_id)
                ->with('success', "Kwitansi {$kwitansiNo} berhasil dibuat.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    // generate number: NNN/MBR/1445H
    private function generateKwitansiNumber(): string
    {
        // get hijri year approximate or configurable
        $hijri = $this->getHijriYearText();

        // get last kwitansi number for this hijri year (so numbering resets per year if desired)
        $last = MuzakiKwitansi::where('kwitansi_no', 'like', "%/MBR/{$hijri}")->orderBy('id', 'desc')->first();

        if ($last) {
            // extract numeric prefix
            $parts = explode('/', $last->kwitansi_no);
            $num = (int)$parts[0];
            $newNum = str_pad($num + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNum = '001';
        }

        return "{$newNum}/MBR/{$hijri}";
    }

    private function getHijriYearText(): string
    {
        // APPROXIMATE CONVERSION: Hijri ≈ (Gregorian - 622) * 33/32
        $g = (int) Carbon::now()->format('Y');
        $h = (int) floor(($g - 622) * 33 / 32);
        // fallback / override: if you want specific year set in config('zakat.hijri_year')
        if (config('zakat.hijri_year')) {
            return config('zakat.hijri_year');
        }
        return $h . 'H';
    }
}
