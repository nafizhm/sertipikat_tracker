<?php

namespace App\Http\Requests;

use App\Models\LokasiPihak;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveLokasiPihakRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $namaRule = Rule::unique('lokasi_pihaks', 'nama');
        $lokasiPihak = $this->route('lokasi_pihak');

        if ($lokasiPihak instanceof LokasiPihak) {
            $namaRule->ignore($lokasiPihak);
        }

        return [
            'nama' => ['required', 'string', 'max:255', $namaRule],
            'keterangan' => ['nullable', 'string', 'max:5000'],
            'nama_pic' => ['nullable', 'string', 'max:255'],
            'no_telp' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+() .-]+$/'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'nama.unique' => 'Nama lokasi / pihak sudah digunakan.',
            'no_telp.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, +, tanda kurung, titik, atau tanda hubung.',
        ];
    }
}
