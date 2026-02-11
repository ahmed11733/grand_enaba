<?php

namespace App\Http\Requests\Admin;

use App\Helpers\Constant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminsRequest extends FormRequest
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

        $routeName = $this->route()->getName();
        return [
            'name'=>'required|string',
            'email'=>['required',
                $routeName=='admins.store'?
                    Rule::unique('users','email')
                        ->where('account_type',Constant::ACCOUNT_TYPE['Admin'])
                    :
                    Rule::unique('users','email')
                        ->where('account_type',Constant::ACCOUNT_TYPE['Admin'])
                        ->whereNot('id',$this->admin_id)

            ],
            'password'=> $routeName == 'admin.admins.update' ?  'nullable' : 'required',
            'role'=>'required',
            'country_code' => 'nullable',
            'phone' => 'nullable',
            'image'    => ['nullable', 'mimes:jpeg,jpg,png,gif', 'max:20000'],


        ];


    }
    public function messages()
    {
        return[
            'name.required'=>__('admin.name-required'),
            'email.required'=>__('admin.email-required'),
            'role.required'=>__('admin.role-required'),
        ];
    }
}
