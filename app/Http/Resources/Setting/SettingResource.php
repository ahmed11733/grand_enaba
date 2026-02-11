<?php

namespace App\Http\Resources\Setting;

use App\Helpers\Constant;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'key'     => $this->key,
            'content'   =>  $this->translateOrNew($request->header('language', 'ar') )->content,
        ];
    }
}
