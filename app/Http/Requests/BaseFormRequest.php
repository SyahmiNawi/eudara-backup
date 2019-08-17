<?php
/**
 * Created by PhpStorm.
 * User: hafiq
 * Date: 20/07/2018
 * Time: 11:21 AM
 */

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Response;

class BaseFormRequest extends FormRequest
{
    protected function failedValidation(Validator $validator)
    {
        if ($this->wantsJson()) {
            $collection  = collect($validator->errors())->flatten()->values()->all();
            $this->httpResponseException($collection);
        }

        parent::failedValidation($validator);
    }

    public function httpResponseException($collection)
    {
        throw new HttpResponseException(Response::error('Validation Error', $collection));
    }
}