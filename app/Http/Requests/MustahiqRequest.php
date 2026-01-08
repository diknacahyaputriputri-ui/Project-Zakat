<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MustahiqRequest extends FormRequest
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
            'kategori' => 'required|string|max:50',
            'keterangan' => 'nullable|string|max:500',
        ];
    }
}
