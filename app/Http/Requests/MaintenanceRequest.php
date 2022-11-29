<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MaintenanceRequest extends FormRequest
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
        switch ($this->method()) {
            case 'POST':
                return [
                    'pesawat_id' => 'required',
                    'work_order' => ['required', 'unique:maintenances,work_order']
                ];
                break;
            case 'PATCH':
                return [
                    'pesawat_id' => 'required',
                    'work_order' => ['required', 'unique:maintenances,work_order,'.$this->id]
                ];
                break;
            default:
                break;
        }

    }

    public function messages()
    {
        return [
            'work_order.unique' => 'Work Order No. ini sudah ada',
        ];
    }
}
