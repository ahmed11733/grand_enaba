<?php

namespace App\Http\Resources\Replacement;

use App\Helpers\Constant;
use App\Http\Resources\JoinMatch\JoinMatchResource;
use App\Http\Resources\Playground\PlaygroundResource;
use App\Http\Resources\User\AgentResource;
use App\Http\Resources\User\UserResource;
use App\Models\JoinMatch;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class ReplacementResource extends JsonResource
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
            'id'                    => $this->id,
            'agent'                 => new AgentResource($this->agent),
            'user'                  => new UserResource($this->user),
            'status'                => $this->status->status,
            'action_by'             => $this->status->action_by ? $this->status->action_by : null ,
            'name'                  => $this->name,
            'date'                  => $this->date,
            'price'                 => $this->price,
            'created_at'            => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at'            => $this->status->created_at->format('Y-m-d H:i:s')
        ];
    }
}
