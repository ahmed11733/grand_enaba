<?php

namespace App\Http\Requests\Api\V100\ContactUs;

use Illuminate\Foundation\Http\FormRequest;

class SetContactUsRequest extends FormRequest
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
            'type'      => ['required','in:1,2'],
            'name'      => ['required', 'string', 'max:190'],
            'email'     => ['nullable', 'email', 'max:100'],
            'phone'     => ['required', 'numeric'],
            'message'   => ['required', 'string', 'max:500'],
        ];
    }
}
