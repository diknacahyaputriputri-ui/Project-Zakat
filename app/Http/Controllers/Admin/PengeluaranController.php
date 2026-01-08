<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    // Tampilkan daftar pengeluaran
    public function index()
    {
        $data = Pengeluaran::latest()->paginate(20);
        return view('admin.pengeluaran.index', compact('data'));
    }

    // Form tambah pengeluaran baru
    public function create()
    {
        return view('admin.pengeluaran.create');
    }

    // Simpan pengeluaran baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pengeluaran' => 'required|string|max:255',
            'petugas' => 'nullable|string|max:255',
            'besar_harga' => 'required|numeric|min:0', // besar harga
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Pengeluaran::create($validated);

        return redirect()->route('admin.pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil ditambahkan.');
    }

    // Form edit pengeluaran
    public function edit(Pengeluaran $pengeluaran)
    {
        return view('admin.pengeluaran.edit', compact('pengeluaran'));
    }

    // Update pengeluaran
    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $validated = $request->validate([
            'nama_pengeluaran' => 'required|string|max:255',
            'petugas' => 'nullable|string|max:255',
            'besar_harga' => 'required|numeric|min:0', // besar harga
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $pengeluaran->update($validated);

        return redirect()->route('admin.pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil diperbarui.');
    }

    // Hapus pengeluaran
    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();

        return back()->with('success', 'Data pengeluaran berhasil dihapus.');
    }
}
