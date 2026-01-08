<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mustahiq;
use Illuminate\Http\Request;

class MustahiqController extends Controller
{
    public function index()
    {
        // JANGAN pakai latest() karena tidak ada created_at
        $data = Mustahiq::orderBy('id', 'desc')->paginate(20);
        return view('admin.mustahiq.index', compact('data'));
    }

    public function create()
    {
        return view('admin.mustahiq.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:255',
            'kategori' => 'required|in:fakir,miskin,amilin,muallaf,riqab,gharimin,fisabilillah,ibnusabil',
            'alamat'   => 'nullable|string',
        ]);

        Mustahiq::create($validated);

        return redirect()
            ->route('admin.mustahiq.index')
            ->with('success', 'Data Mustahiq berhasil ditambahkan.');
    }

    public function edit(Mustahiq $mustahiq)
    {
        return view('admin.mustahiq.edit', compact('mustahiq'));
    }

    public function update(Request $request, Mustahiq $mustahiq)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:255',
            'kategori' => 'required|in:fakir,miskin,amilin,muallaf,riqab,gharimin,fisabilillah,ibnusabil',
            'alamat'   => 'nullable|string',
        ]);

        $mustahiq->update($validated);

        return redirect()
            ->route('admin.mustahiq.index')
            ->with('success', 'Data Mustahiq berhasil diperbarui.');
    }

    public function destroy(Mustahiq $mustahiq)
    {
        $mustahiq->delete();
        return back()->with('success', 'Data Mustahiq berhasil dihapus.');
    }
}
