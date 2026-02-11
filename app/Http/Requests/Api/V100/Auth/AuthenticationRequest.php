<?php

namespace App\Http\Requests\Api\V100\Auth;

use App\Helpers\Constant;
use App\Services\RespondActive;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class AuthenticationRequest extends FormRequest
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
            'account_type' => ['required' , 'in:'.Constant::ACCOUNT_TYPE['User'].','.Constant::ACCOUNT_TYPE['Agent']] ,
            'profile_image'    => ['nullable', 'mimes:jpeg,jpg,png,gif', 'max:20000'],
            'name'             => ['nullable', 'min:3'],
            'personal_card_image' =>  [
                'nullable',
                'required_if:account_type,'.Constant::ACCOUNT_TYPE['Agent'],
                'mimes:jpeg,jpg,png,gif',
                'max:20000'
            ],
            'educational_degree_image' => [
                'nullable',
                'required_if:account_type,'.Constant::ACCOUNT_TYPE['Agent'],
                'mimes:jpeg,jpg,png,gif',
                'max:20000'
            ],
//            'phone'     => auth('sanctum')->user() ?
//                ['required', 'max:150',
//                    Rule::unique('users' , 'phone')
//                ] :
//                ['required', 'max:150'],
            'phone' =>   ['required', 'max:150',
                Rule::unique('users' , 'phone')
            ],
            'country_code'  => ['required', 'max:6'],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(RespondActive::clientError(
            RespondActive::stringifyErrors($validator->errors())
        ));
    }
}
