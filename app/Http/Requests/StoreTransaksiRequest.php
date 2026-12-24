<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransaksiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_penerima' => ['required', 'integer', 'exists:mst_penerima,id_penerima'],
            'id_komoditas' => ['required', 'integer', 'exists:mst_komoditas,id_komoditas'],
            'jumlah_beli' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_penerima.required' => 'Silakan pilih penerima terlebih dahulu.',
            'id_penerima.integer' => 'Data penerima tidak valid.',
            'id_penerima.exists' => 'Penerima yang dipilih tidak ditemukan.',
            'id_komoditas.required' => 'Silakan pilih komoditas terlebih dahulu.',
            'id_komoditas.integer' => 'Data komoditas tidak valid.',
            'id_komoditas.exists' => 'Komoditas yang dipilih tidak ditemukan.',
            'jumlah_beli.required' => 'Jumlah beli wajib diisi.',
            'jumlah_beli.integer' => 'Jumlah beli harus berupa bilangan bulat.',
            'jumlah_beli.min' => 'Jumlah beli minimal 1.',
        ];
    }
}
