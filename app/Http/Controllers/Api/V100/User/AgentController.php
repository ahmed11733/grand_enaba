<?php

namespace App\Http\Controllers\Api\V100\User;

use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Agent\GetAgentsRequest;
use App\Http\Resources\User\AgentResource;
use App\Models\AppSetting;
use App\Models\User;
use App\Services\Agent\AgentService;
use App\Services\RespondActive;
use Illuminate\Http\Request;

class AgentController extends Controller
{

    public function getAllAgents(GetAgentsRequest $request){

        switch ($request->order_by){
            case Constant::FILTER_AGENTS_ORDER_BY['Nearest']:
                $orderByKey = 'distance';
                $orderBySort = 'asc';
                break;
            case Constant::FILTER_AGENTS_ORDER_BY['Furthest']:
                $orderByKey = 'distance';
                $orderBySort = 'desc';
                break;
            case Constant::FILTER_AGENTS_ORDER_BY['Highest rate']:
                $orderByKey = 'avg_rate';
                $orderBySort = 'desc';
                break;
            case Constant::FILTER_AGENTS_ORDER_BY['Lowest rate']:
                $orderByKey = 'avg_rate';
                $orderBySort = 'asc';
                break;
            case Constant::FILTER_AGENTS_ORDER_BY['Highest replacements']:
                $orderByKey = 'replacements_count';
                $orderBySort = 'desc';
                break;
            case Constant::FILTER_AGENTS_ORDER_BY['Lowest replacements']:
                $orderByKey = 'replacements_count';
                $orderBySort = 'asc';
                break;
        }

        $agents = AgentResource::collection(
            AgentService::agentsBasedOnParameters([
                'search'        => $request->search,
                'orderByKey'    => $orderByKey ?? 'id',
                'orderBySort'   => $orderBySort ??  'desc',
                'limit'         => 15,
                'paginate'      => true
            ])
        )->response()->getData();

        return RespondActive::success('The action ran successfully!', $agents);

    }

    public function  show($agent_id){
        $agent = User::where('id' , $agent_id )->first();

        // Calculate replacement price
        $replacements_price = AppSetting::where('key' , 'replacements_price')->first()->value;
        $added_price = $agent->distance * AppSetting::where('key' , 'price_per_kilo')->first()->value ;
        $total_price = $replacements_price + $added_price;


        return RespondActive::success('The action ran successfully!', new AgentResource($agent));
    }


}
