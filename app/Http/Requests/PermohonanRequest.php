<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PermohonanRequest extends FormRequest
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
            'agensi_id' => 'required',
            'negeri_id' => 'required',
            'tarikh_penugasan'=> 'required',
            'masa_penugasan'=> 'required',
            'penugasan' => 'required',
            'tempat_pendaratan' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'penugasan.required' => 'Jenis Penugasan is required',
        ];
    }
}
