<?php

namespace App\Http\Resources\User;

use App\Helpers\Constant;
use App\Models\AppSetting;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class AgentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {

        // Calculate replacement price
        $replacements_price = AppSetting::where('key' , 'replacements_price')->first()->value;
        $added_price = $this->distance * AppSetting::where('key' , 'price_per_kilo')->first()->value ;
        $total_price = $replacements_price + $added_price;


        return [
            'id'            => $this->id,
            'account_type'  => $this->account_type,
            'name'          => $this->name,
            'email'         => $this->email,
            'data_of_birth' => $this->date_of_birth,
            'country_code'  => $this->country_code,
            'phone'         => $this->phone,
            'status'        => $this->status,
            'verified'      => $this->verified,
            'image'         => $this->image(),
            'personal_card_image'           => $this->personal_card_image(),
            'educational_degree_image'      => $this->educational_degree_image(),
            'notifications_count'           => $this->notifications_count,
            'replacements_count'            => $this->replacements_count,
            'distance'      => $this->distance,
            'rate_count'    => $this->rate_count,
            'avg_rate'      => $this->avg_rate,
            'created_at'    => $this->created_at->format('d F Y'),
            'token'         => $this->token,
            'replacement_price' => round($total_price , 2)

        ];
    }
}
