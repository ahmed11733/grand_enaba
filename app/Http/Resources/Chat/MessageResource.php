<?php

namespace App\Http\Resources\Chat;

use App\Http\Resources\User\UserResource;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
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
            'message'       => $this->message,
            'image'         => $this->image() ? $this->image() : null,
            'time'          => Carbon::parse($this->created_at)->format('d F Y h:i A'),
            'user'          => new UserResource($this->sender)
        ];
    }
}
