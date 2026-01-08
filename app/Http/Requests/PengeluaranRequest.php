<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengeluaranRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'tanggal' => 'required|date',
            'jenis_pengeluaran' => 'required|string|max:100',
            'jumlah_uang' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string|max:500',
        ];
    }
}
