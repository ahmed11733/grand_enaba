<?php

namespace App\Http\Controllers\Api\V100\User;

use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Home\HomeRequest;
use App\Http\Resources\User\AgentResource;
use App\Models\User;
use App\Services\RespondActive;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function index(Request $request)
    {
        $user = auth()->user();

        $best_agents = User::whereHas('rate')
            ->where('verified' , Constant::USER_VERIFIED['Verified'])
            ->orderBy('avg_rate', 'DESC')
            ->get()
            ->take(4);

        $nearest_agents = User::where('account_type',Constant::ACCOUNT_TYPE['Agent'])
            ->where('verified' , Constant::USER_VERIFIED['Verified'])
            ->orderBy('distance', 'asc')
            ->get()
            ->take(4);

        return RespondActive::success('The action ran successfully!',
            [
                'best_agents'     => AgentResource::collection($best_agents),
                'nearest_agents'    => AgentResource::collection($nearest_agents),
                'free_umrah'    => $user?->free_umrah,//'1 => Has not taken the free Umrah yet, 2 => Has taken the free Umrah, 3 => Has performed the free Umrah'
            ]);
    }

}
