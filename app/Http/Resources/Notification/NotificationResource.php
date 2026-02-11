<?php

namespace App\Http\Resources\Notification;

use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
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
            'id'            => $this->id,
            'title'          =>$this->translateOrNew($request->header('language', 'ar') )->title,// $this->title,
            'description'   => $this->translateOrNew($request->header('language', 'ar') )->description,//$this->description,
            'target_id'  => $this->target_id,
            'type'   => $this->type,
            'created_at'    => $this->created_at,
        ];
    }
}
