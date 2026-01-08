<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MuzakiRequest extends FormRequest
{
    public function authorize()
    {
        return true; 
    }

    public function rules()
    {
        return [
            'nama' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:200',
            'jenis_zakat' => 'required|string|max:50',
            'jumlah' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
        ];
    }
}
