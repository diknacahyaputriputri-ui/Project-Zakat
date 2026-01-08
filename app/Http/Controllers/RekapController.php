<?php

namespace App\Http\Controllers;

use App\Models\Rekap;
use App\Http\Requests\RekapRequest;

class RekapController extends Controller
{
    public function index()
    {
        $data = Rekap::orderBy('tanggal', 'desc')->get();
        return view('admin.rekap.index', compact('data'));
    }

    public function create()
    {
        return view('admin.rekap.create');
    }

    public function store(RekapRequest $request)
    {
        Rekap::create($request->validated());
        return redirect()->route('admin.rekap.index')
            ->with('success', 'Rekap Harian berhasil ditambahkan');
    }

    public function edit(Rekap $rekap)
    {
        return view('admin.rekap.edit', compact('rekap'));
    }

    public function update(RekapRequest $request, Rekap $rekap)
    {
        $rekap->update($request->validated());
        return redirect()->route('admin.rekap.index')
            ->with('success', 'Rekap Harian berhasil diperbarui');
    }

    public function destroy(Rekap $rekap)
    {
        $rekap->delete();
        return redirect()->route('admin.rekap.index')
            ->with('success', 'Rekap Harian berhasil dihapus');
    }
}
