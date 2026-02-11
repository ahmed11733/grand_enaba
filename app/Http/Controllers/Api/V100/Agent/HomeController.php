<?php

namespace App\Http\Controllers\Api\V100\Agent;

use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Agent\ChangeAgentStatusRequest;
use App\Http\Requests\Api\V100\Home\HomeRequest;
use App\Http\Resources\Rate\RateResource;
use App\Http\Resources\User\AgentResource;
use App\Models\Rate;
use App\Models\User;
use App\Services\RespondActive;
use Illuminate\Http\Request;


class HomeController extends Controller
{

    public function index()
    {
        $user = User::find(auth('sanctum')->user()->id);
         $user->update([
                'distance' => request()->distance
            ]);

            $rates = Rate::where('agent_id' , auth('sanctum')->user()->id)
                ->with('agent' , function ($query) {
                    $query->orderBy('created_at', 'asc');
                })
                ->get()
                ->take(5);

            return RespondActive::success('The action ran successfully!',[
                'rates'    => RateResource::collection($rates),
            ]);

    }


    public  function changeStatus(ChangeAgentStatusRequest $request){
        $user = User::findOrFail(auth('sanctum')->user()->id);
        $user->update([
            'status' => $request->status
        ]);
        return RespondActive::success('Agent status updated successfully!');
    }

}
