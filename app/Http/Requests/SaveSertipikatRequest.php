<?php

namespace App\Http\Requests;

use App\Models\Sertipikat;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveSertipikatRequest extends FormRequest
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
        $nomorSertipikatRule = Rule::unique('sertipikats', 'nomor_sertipikat');
        $sertipikat = $this->route('sertipikat');

        if ($sertipikat instanceof Sertipikat) {
            $nomorSertipikatRule->ignore($sertipikat);
        }

        return [
            'lokasi_pihak_id' => ['nullable', 'integer', 'exists:lokasi_pihaks,id'],
            'nomor_sertipikat' => ['required', 'string', 'max:100', $nomorSertipikatRule],
            'jenis' => ['required', 'string', 'max:50'],
            'atas_nama' => ['required', 'string', 'max:255'],
            'luas' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'nomor_kavling' => ['nullable', 'string', 'max:100'],
            'cluster_perumahan' => ['nullable', 'string', 'max:255'],
            'tanggal_terbit' => ['required', 'date'],
            'scan_sertipikat' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'catatan' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nomor_sertipikat.unique' => 'Nomor sertipikat sudah digunakan.',
            'scan_sertipikat.mimes' => 'Scan sertipikat harus berupa PDF, JPG, JPEG, atau PNG.',
            'scan_sertipikat.max' => 'Ukuran scan sertipikat maksimal 5 MB.',
        ];
    }
}
