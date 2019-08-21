<?php

namespace App\Http\Requests;

class UserRequest extends BaseFormRequest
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
                    'nama' => 'required',
                    'nama_panggilan' => 'required',
                    'jawatan_id' => 'required',
                    'email' => 'required|email|unique:users,email',
                    'roles' => 'required',
                    'kategori_id' => 'required',
                    'pengkalan_id' => 'required',
                    'no_kp' => 'required',
                ];
                break;
            case 'PATCH':
                return [
                    'nama' => 'required',
                    'nama_panggilan' => 'required',
                    'jawatan_id' => 'required',
                    'email' => 'required|email|unique:users,email,'.$this->id,
                    'roles' => 'required',
                    'kategori_id' => 'required',
                    'pengkalan_id' => 'required',
                    'no_kp' => 'required',
                ];
                break;
            default:
                break;
        }
    }
}
