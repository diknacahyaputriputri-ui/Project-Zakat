<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RekapRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'tanggal' => 'required|date',
            'total_muzaki' => 'required|integer|min:0',
            'total_zakat_uang' => 'required|numeric|min:0',
            'total_beras_liter' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string|max:500',
        ];
    }
}
