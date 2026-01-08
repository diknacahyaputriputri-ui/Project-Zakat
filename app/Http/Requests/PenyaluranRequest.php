<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PenyaluranRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'tanggal' => 'required|date',
            'jenis' => 'required|string|max:50',
            'penerima' => 'required|string|max:100',
            'jumlah_uang' => 'nullable|numeric|min:0',
            'jumlah_beras_kg' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string|max:500',
        ];
    }
}
