<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SaveRiwayatRequest extends FormRequest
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
        return [
            'sertipikat_id' => ['required', 'integer', 'exists:sertipikats,id'],
            'nama_menyerahkan' => ['required', 'string', 'max:255'],
            'nama_menerima' => ['required', 'string', 'max:255'],
            'keperluan' => ['required', 'string', 'max:5000'],
            'tanggal' => ['required', 'date'],
            'bukti' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'bukti.mimes' => 'Bukti harus berupa PDF, JPG, JPEG, atau PNG.',
            'bukti.max' => 'Ukuran bukti maksimal 10 MB.',
        ];
    }
}
