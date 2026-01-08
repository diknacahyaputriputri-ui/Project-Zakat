<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penyaluran;
use App\Models\Mustahiq;
use Illuminate\Http\Request;

class PenyaluranController extends Controller
{
    public function index()
    {
        // Gunakan kolom 'tanggal' untuk sorting
        $data = Penyaluran::with('mustahiq')
            ->orderBy('tanggal', 'desc')
            ->paginate(20);

        return view('admin.penyaluran.index', compact('data'));
    }

    public function create()
    {
        $mustahiqs = Mustahiq::orderBy('nama')->get();
        return view('admin.penyaluran.create', compact('mustahiqs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mustahiq_id' => 'nullable|exists:mustahiq,id',
            'nama_petugas' => 'required|string|max:255',
            'wilayah_penyaluran' => 'required|string|max:255',
            'jumlah_mustahiq' => 'nullable|integer',
            'isi_amplop' => 'nullable|numeric',
            'jumlah_zakat_fitrah' => 'nullable|numeric',
            'jumlah_zakat_maal' => 'nullable|numeric',
            'jumlah_infaq_shodaqoh' => 'nullable|numeric',
            'jumlah_fidyah' => 'nullable|numeric',
            'jumlah_wakaf_tunai' => 'nullable|numeric',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        // Hitung total otomatis
        $validated['total'] = 
            ($validated['jumlah_zakat_fitrah'] ?? 0) +
            ($validated['jumlah_zakat_maal'] ?? 0) +
            ($validated['jumlah_infaq_shodaqoh'] ?? 0) +
            ($validated['jumlah_fidyah'] ?? 0) +
            ($validated['jumlah_wakaf_tunai'] ?? 0);

        Penyaluran::create($validated);

        return redirect()
            ->route('admin.penyaluran.index')
            ->with('success', 'Data penyaluran berhasil ditambahkan.');
    }

    public function edit(Penyaluran $penyaluran)
    {
        $mustahiqs = Mustahiq::orderBy('nama')->get();
        return view('admin.penyaluran.edit', compact('penyaluran', 'mustahiqs'));
    }

    public function update(Request $request, Penyaluran $penyaluran)
    {
        $validated = $request->validate([
            'mustahiq_id' => 'nullable|exists:mustahiq,id',
            'nama_petugas' => 'required|string|max:255',
            'wilayah_penyaluran' => 'required|string|max:255',
            'jumlah_mustahiq' => 'nullable|integer',
            'isi_amplop' => 'nullable|numeric',
            'jumlah_zakat_fitrah' => 'nullable|numeric',
            'jumlah_zakat_maal' => 'nullable|numeric',
            'jumlah_infaq_shodaqoh' => 'nullable|numeric',
            'jumlah_fidyah' => 'nullable|numeric',
            'jumlah_wakaf_tunai' => 'nullable|numeric',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        // Hitung total otomatis
        $validated['total'] = 
            ($validated['jumlah_zakat_fitrah'] ?? 0) +
            ($validated['jumlah_zakat_maal'] ?? 0) +
            ($validated['jumlah_infaq_shodaqoh'] ?? 0) +
            ($validated['jumlah_fidyah'] ?? 0) +
            ($validated['jumlah_wakaf_tunai'] ?? 0);

        $penyaluran->update($validated);

        return redirect()
            ->route('admin.penyaluran.index')
            ->with('success', 'Data penyaluran berhasil diperbarui.');
    }

    public function destroy(Penyaluran $penyaluran)
    {
        $penyaluran->delete();
        return back()->with('success', 'Data penyaluran berhasil dihapus.');
    }
}
