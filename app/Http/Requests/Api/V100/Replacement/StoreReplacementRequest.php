<?php

namespace App\Http\Requests\Api\V100\Replacement;

use App\Helpers\Constant;
use App\Models\Advertisement;
use App\Services\RespondActive;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class StoreReplacementRequest extends FormRequest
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
            'agent_id'  => [
                Rule::exists('users', 'id')
                ->where('account_type' , Constant::ACCOUNT_TYPE['Agent'])
            ],
//            'status'  => ['nullable'],
//            'price'   => ['nullable'],
            'name'    => ['required' ,'min:3'],
            'date'    => ['required' ,'date'],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(RespondActive::clientError(
            RespondActive::stringifyErrors($validator->errors())
        ));
    }
}
