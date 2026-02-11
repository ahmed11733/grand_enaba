<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class AppSettingRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        $routeName = $this->route()->getName();
        if ($routeName == 'admin.app-settings.store') {
            return [
//                'key' => ['required'],
                'value' => ['required'],
            ];
        } elseif ($routeName == 'admin.app-settings.update') {
            return [
//                'key' => ['required'],
                'value' => ['required'],
            ];
        }
    }
}
