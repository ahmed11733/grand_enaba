<?php

namespace App\Http\Requests\Api\V100\Replacement;

use App\Helpers\Constant;
use App\Models\Advertisement;
use App\Services\RespondActive;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class ChangeReplacementStatusRequest extends FormRequest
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
        if (auth()->user()->account_type == Constant::ACCOUNT_TYPE['User']){
            return [
                'replacement_id'  => [
                    'integer',
                    Rule::exists('replacements', 'id')
                ],
                'action_by'  => [
                    'nullable',
                    'integer',
                    Rule::exists('users', 'id')
                ],
                'status'    => ['required' ,'in:'.Constant::REPLACEMENT_STATUS['Coming'].','.Constant::REPLACEMENT_STATUS['Cancelled'].','.Constant::REPLACEMENT_STATUS['Pending']],
            ];
        }else{
            return [
                'replacement_id'  => [
                    'integer',
                    Rule::exists('replacements', 'id')
                ],
                'status'    => ['required' ,'in:'.Constant::REPLACEMENT_STATUS['Accepted'].','.Constant::REPLACEMENT_STATUS['Rejected'].','.Constant::REPLACEMENT_STATUS['Started'].','.Constant::REPLACEMENT_STATUS['Finished'].','.Constant::REPLACEMENT_STATUS['Cancelled']],
            ];
        }

    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(RespondActive::clientError(
            RespondActive::stringifyErrors($validator->errors())
        ));
    }
}
