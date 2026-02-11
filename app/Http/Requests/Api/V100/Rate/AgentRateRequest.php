<?php

namespace App\Http\Requests\Api\V100\Rate;

use App\Helpers\Constant;
use App\Models\Advertisement;
use App\Services\RespondActive;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class AgentRateRequest extends FormRequest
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
                'required',
                Rule::exists('users', 'id')
                    ->where('account_type', Constant::ACCOUNT_TYPE['Agent'])
            ],
            'replacement_id'  => [
                'required',
                Rule::exists('replacements', 'id')
            ],
            'rate'      => ['nullable', 'lte:5'],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(RespondActive::clientError(
            RespondActive::stringifyErrors($validator->errors())
        ));
    }
}
