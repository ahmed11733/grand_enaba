<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class NotificationsRequest extends FormRequest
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
            'ar.title'=>['required'],
            'en.title'=>['required'],
            'ar.description'=>['required'],
            'en.description'=>['required'],
            'fr.description'=>['required'],
            'fr.title'=>['required'],
            'users'=>['required','array','min:1'],
        ];
    }
}
