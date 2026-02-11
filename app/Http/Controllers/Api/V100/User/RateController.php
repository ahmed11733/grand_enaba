<?php

namespace App\Http\Controllers\Api\V100\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Rate\AgentRateRequest;
use App\Http\Resources\Advertisement\ReviewResource;
use App\Http\Resources\Rate\RateResource;
use App\Models\Rate;
use App\Models\User;
use App\Services\RespondActive;

class RateController extends Controller
{

    public function store(AgentRateRequest $request){


        $rate = Rate::create([
            'user_id'       => auth('user')->user()->id ,
            'agent_id'      => $request->agent_id,
            'replacement_id' => $request->replacement_id,
            'rate'          => $request->rate
        ]);

        $agent = User::find($request->agent_id);

        $agent->update([
            'avg_rate'      => $agent->rate->avg('rate'),
            'rate_count'    => $agent->rate_count + 1
        ]);

        return RespondActive::success('The action ran successfully!', new RateResource($rate));

    }

}
