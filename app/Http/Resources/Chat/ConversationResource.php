<?php

namespace App\Http\Resources\Chat;

use App\Http\Resources\User\UserResource;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class ConversationResource extends JsonResource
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
            'message'       => $this->message->message != null ? $this->message->message : "message",
            'user'          => new UserResource($this['user']),
            'time'          => Carbon::parse($this->created_at)->format('H:i'),
            'replacement_id'      => $this->message->replacement_id != null ? $this->message->replacement_id:0,
            'status'          => $this->message->replacement != null ? $this->message->replacement->status->status:'',
        ];
    }
}
