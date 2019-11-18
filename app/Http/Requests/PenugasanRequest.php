<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PenugasanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'pesawat_id' => 'required',
            'rujukan_pegawai' => 'required',
            'arrival_lokasi' => 'required',
            'departure_lokasi' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'pesawat_id.required' => 'Pesawat is required',
            'arrival_lokasi.required' => 'Lokasi is required',
            'rujukan_pegawai.required' => 'Pegawai Rujukan is required',
            'departure_lokasi.required' => 'Lokasi is required',
        ];
    }
}
