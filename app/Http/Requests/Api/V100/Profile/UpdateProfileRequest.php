<?php

namespace App\Http\Requests\Api\V100\Profile;

use App\Helpers\Constant;
use App\Models\Advertisement;
use App\Services\RespondActive;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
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
            'name'          => ['required', 'string', 'max:190'],
            'phone'         => [
                'nullable',
                Rule::unique('users')
                    ->whereNot('id', auth()->id())
            ],
            'email'         => [
                'nullable',
                'email',
                Rule::unique('users')
                    ->whereNot('id', auth()->id())
            ],
            'date_of_birth' => ['nullable' , 'date' ,'before:today'],
            'profile_image'    => ['nullable', 'mimes:jpeg,jpg,png,gif', 'max:20000'],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(RespondActive::clientError(
            RespondActive::stringifyErrors($validator->errors())
        ));
    }
}
