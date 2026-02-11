<?php

namespace App\Http\Resources\Rate;

use App\Http\Resources\Playground\PlaygroundResource;
use App\Http\Resources\User\AgentResource;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class RateResource extends JsonResource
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
            'user'         => new UserResource($this->user),
            'rate'          => $this->rate,
            'created_at'            => $this->created_at->format('Y-m-d'),
        ];
    }
}
