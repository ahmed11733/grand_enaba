<?php

namespace Database\Factories;

use App\Helpers\Constant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $user_id = User::where('account_type' , Constant::ACCOUNT_TYPE['User'])->inRandomOrder()->implode('id')->get();
        $agent_id = User::where('account_type' , Constant::ACCOUNT_TYPE['Agent'])->inRandomOrder()->implode('id')->get();
        return [
            'user_id' => $user_id[0],
            'agent_id' => $agent_id[0],
            'rate'  => $this->faker->randomFloat(0.1,1,5)
        ];
    }
}
