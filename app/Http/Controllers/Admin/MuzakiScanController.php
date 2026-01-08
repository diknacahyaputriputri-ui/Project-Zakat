<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\LocalOcrService;
use App\Models\Muzaki;
use App\Models\MuzakiScan;
use App\Models\MuzakiKwitansi;

class MuzakiScanController extends Controller
{
    public function createMuzakiFromScan(Request $request, LocalOcrService $ocr)
    {
        $request->validate([
            'scan' => 'required|image|max:10240', // 10MB
        ]);

        // Simpan file
        $scanPath = $request->file('scan')->store('scan_muzaki', 'public');
        $fullPath = storage_path('app/public/' . $scanPath);

        // Jalankan OCR
        $ocrText = $ocr->scan($fullPath);

        if (!$ocrText) {
            return back()->with('error', 'Gagal membaca teks dari gambar. Pastikan resolusi jelas.');
        }

        // Ekstraksi teks OCR
        $nama   = $this->extractName($ocrText);
        $jenis  = $this->extractJenisZakat($ocrText);
        $uang   = $this->extractUang($ocrText);
        $beras  = $this->extractBeras($ocrText);
        $tgl    = $this->extractTanggal($ocrText);

        // Buat Muzaki baru
        $muzaki = Muzaki::create([
            'nama' => $nama,
            'alamat' => '-',
            'jenis_zakat' => strtolower($jenis),
            'jumlah_uang' => $uang,
            'jumlah_beras_liter' => $beras,
            'tanggal' => $tgl,
        ]);

        // Simpan scan ke tabel muzaki_scans
        MuzakiScan::create([
            'muzaki_id' => $muzaki->id,
            'scan_file' => $scanPath,
            'scan_text' => $ocrText,
        ]);

        // Generate kwitansi otomatis
        $kwNo = $this->generateKwitansiNumber();

        MuzakiKwitansi::create([
            'muzaki_id' => $muzaki->id,
            'kwitansi_no' => $kwNo,
        ]);

        return redirect()->route('admin.muzaki.index')
            ->with('success', 'Data berhasil dibuat dari hasil OCR.');
    }

    // =============================
    // FUNGSI EKSTRAKSI TEKS OCR
    // =============================

    private function extractName($text)
    {
        if (preg_match('/Nama[:;\-]?\s*(.+)/i', $text, $m)) {
            return trim($m[1]);
        }
        return 'Tidak terdeteksi';
    }

    private function extractJenisZakat($text)
    {
        if (preg_match('/Jenis\s*Zakat[:;\-]?\s*(.+)/i', $text, $m)) {
            return trim($m[1]);
        }
        return 'fitrah';
    }

    private function extractUang($text)
{
    if (!$text) return 0;

    // Pola OCR sering salah baca Uang menjadi Yang, Uanq, Uan9, Yanq, dll.
    $pattern = '/(?:Uang|Yang|Uanq|Uan9|Yanq|Yan9|Uan9|Uaq|Yaq)\s*[:=\-]?\s*([0-9\.\,]+)/i';

    if (preg_match($pattern, $text, $m)) {
        // bersihkan semua karakter non-angka
        $angka = preg_replace('/[^0-9]/', '', $m[1]);
        return intval($angka);
    }

    // fallback — cari angka besar (misal 50000, 150000)
    if (preg_match('/\b([1-9][0-9]{3,})\b/', $text, $m)) {
        return intval($m[1]);
    }

    return 0;
    }

    private function extractBeras($text)
    {
        if (!$text) return 0;

        // 1. Deteksi format: Uang: 50000
        if (preg_match('/Beras[:=\-]?\s*([0-9\.\,]+)/i', $text, $m)) {
            // Bersihkan angka dari format ribuan
            $angka = preg_replace('/[^0-9]/', '', $m[1]);
            return intval($angka);
        }

        // 2. Deteksi format: Uang 50000
        if (preg_match('/Beras\s+([0-9\.\,]+)/i', $text, $m)) {
            $angka = preg_replace('/[^0-9]/', '', $m[1]);
            return intval($angka);
        }

        return 0;
    }

    private function extractTanggal($text)
{
    if (!$text) return now()->toDateString();

    // Menangkap format tanggal umum:
    // 2025-12-05
    // 2025/12/05
    // 05-12-2025
    // 05/12/2025
    // dan variasinya
    if (preg_match('/Tanggal[:\s\-]*([0-9]{2,4}[-\/][0-9]{1,2}[-\/][0-9]{2,4})/i', $text, $m)) {
        $raw = trim($m[1]);

        // Ubah semua "/" jadi "-"
        $clean = str_replace('/', '-', $raw);

        // Format yang benar (Y-m-d)
        $parts = explode('-', $clean);

        // Format 2025-12-05
        if (strlen($parts[0]) === 4) {
            return $clean;
        }

        // Format terbalik 05-12-2025
        if (strlen($parts[2]) === 4) {
            return $parts[2] . "-" . $parts[1] . "-" . $parts[0];
        }
    }

    // fallback
    return now()->toDateString();
    }


    // =============================
    // GENERATE KWITANSI
    // =============================

    private function generateKwitansiNumber()
    {
        $hijri = date('Y') - 579;
        $h = $hijri . "H";

        $last = MuzakiKwitansi::where('kwitansi_no', 'like', "%/MBR/{$h}")
            ->orderBy('id', 'desc')
            ->first();

        if ($last) {
            $parts = explode('/', $last->kwitansi_no);
            $num = intval($parts[0]) + 1;
            $newNum = str_pad($num, 3, '0', STR_PAD_LEFT);
        } else {
            $newNum = '001';
        }

        return "{$newNum}/MBR/{$h}";
    }
}
