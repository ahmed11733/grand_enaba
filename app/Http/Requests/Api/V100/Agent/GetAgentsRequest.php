<?php

namespace App\Http\Requests\Api\V100\Agent;

use App\Helpers\Constant;
use App\Services\RespondActive;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class GetAgentsRequest extends FormRequest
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

        // Request contains [ types , *** durations *** , city_ids , service_ids , has_discount , order_by ]


        return [
            'order_by'          => [
                'nullable',
                Rule::in([
                    Constant::FILTER_AGENTS_ORDER_BY['Nearest'],
                    Constant::FILTER_AGENTS_ORDER_BY['Furthest'],
                    Constant::FILTER_AGENTS_ORDER_BY['Highest rate'],
                    Constant::FILTER_AGENTS_ORDER_BY['Lowest rate'],
                    Constant::FILTER_AGENTS_ORDER_BY['Highest replacements'],
                    Constant::FILTER_AGENTS_ORDER_BY['Lowest replacements'],
                ])
            ],

        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(RespondActive::clientError(
            RespondActive::stringifyErrors($validator->errors())
        ));
    }
}
