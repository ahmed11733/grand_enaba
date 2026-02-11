<?php

namespace App\Http\Resources\User;

use App\Helpers\Constant;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'referral_code' => $this->referral_code,
            'account_type'  => $this->account_type,
            'name'          => $this->name,
            'email'         => $this->email,
            'data_of_birth' => $this->date_of_birth,
            'country_code'  => $this->country_code,
            'phone'         => $this->phone,
            'status'        => $this->status,
            'verified'      => $this->verified,
            'image'         => $this->image(),
            'notifications_count'   => $this->notifications_count,
            'created_at'    => $this->created_at->format('d F Y'),
            'free_umrah'    => $this->free_umrah,//'1 => Has not taken the free Umrah yet, 2 => Has taken the free Umrah, 3 => Has performed the free Umrah'
            'token'         => $this->token,
        ];
    }
}
