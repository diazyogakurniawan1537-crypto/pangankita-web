<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KomoditasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_komoditas' => [
                'required', 'string', 'max:20',
                Rule::unique('mst_komoditas', 'kode_komoditas')
                    ->ignore($this->route('id_komoditas'), 'id_komoditas'),
            ],
            'nama_komoditas' => ['required', 'string', 'max:100'],
            'satuan' => ['required', 'string', 'max:20'],
            'harga_normal' => ['required', 'integer', 'min:0', 'max:2000000000'],
            'stok' => ['required', 'integer', 'min:0', 'max:2000000000'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute melebihi batas maksimal (:max).',
            'unique' => ':attribute sudah dipakai.',
        ];
    }
}
