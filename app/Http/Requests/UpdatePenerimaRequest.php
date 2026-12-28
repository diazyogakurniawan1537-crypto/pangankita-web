<?php

namespace App\Http\Requests;

use App\Models\Penerima;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePenerimaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    private function maxKuota(): int
    {
        $kategori = $this->input('kategori');

        return is_string($kategori)
            ? (Penerima::KUOTA_AWAL[$kategori] ?? 10)
            : 10;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $idPenerima = $this->route('id_penerima');
        if ($idPenerima instanceof Penerima) {
            $idPenerima = $idPenerima->getKey();
        }

        $maxKuota = $this->maxKuota();

        return [
            'nik_nib' => [
                'required',
                'digits_between:13,20',
                Rule::unique('mst_penerima', 'nik_nib')->ignore($idPenerima, 'id_penerima'),
            ],
            'nama_penerima' => ['required', 'string', 'max:100'],
            'kategori' => ['required', Rule::in(array_keys(Penerima::KATEGORI_LABELS))],
            'sisa_kuota' => ['required', 'integer', 'min:0', 'max:'.$maxKuota],
            'no_hp' => ['nullable', 'string', 'max:15'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $maxKuota = $this->maxKuota();

        return [
            'nik_nib.required' => 'NIK / NIB wajib diisi.',
            'nik_nib.digits_between' => 'NIK / NIB harus berupa angka dengan panjang 13 sampai 20 digit.',
            'nik_nib.unique' => 'NIK / NIB sudah terdaftar.',
            'nama_penerima.required' => 'Nama penerima wajib diisi.',
            'nama_penerima.string' => 'Nama penerima harus berupa teks.',
            'nama_penerima.max' => 'Nama penerima maksimal 100 karakter.',
            'kategori.required' => 'Kategori penerima wajib dipilih.',
            'kategori.in' => 'Kategori penerima tidak valid.',
            'sisa_kuota.required' => 'Sisa kuota wajib diisi.',
            'sisa_kuota.integer' => 'Sisa kuota harus berupa bilangan bulat.',
            'sisa_kuota.min' => 'Sisa kuota tidak boleh kurang dari 0.',
            'sisa_kuota.max' => "Sisa kuota untuk kategori ini maksimal {$maxKuota}.",
            'no_hp.string' => 'Nomor HP harus berupa teks.',
            'no_hp.max' => 'Nomor HP maksimal 15 karakter.',
        ];
    }
}
