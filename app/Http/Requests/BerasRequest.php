<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BerasRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'tanggal' => 'required|date',
            'liter' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string|max:500',
        ];
    }
}
