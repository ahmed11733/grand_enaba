<?php

namespace App\Http\Controllers\Api\V100\Agent;

use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Settings\GetSettingRequest;
use App\Http\Resources\Setting\ContactUsResource;
use App\Http\Resources\Setting\SettingResource;
use App\Http\Resources\User\UserResource;
use App\Http\Resources\User\WalletHistoryResource;
use App\Models\Country;
use App\Models\Setting;
use App\Models\User;
use App\Models\WalletHistory;
use App\Services\RespondActive;
use Illuminate\Http\Request;

class GetWalletHistory extends Controller
{
    public function __invoke(Request $request)
    {
        $wallet_history = WalletHistory::with('user')
            ->where('agent_id' , auth()->user()->id , function ($query) {
                $query->text;
            })->orderBy('created_at', 'DESC')
            ->paginate();

        $user = User::find(auth()->user()->id);


        return RespondActive::success('The action ran successfully!', ['total' => auth()->user()->wallet ,
            'history' => WalletHistoryResource::collection($wallet_history)->response()->getData()]);
    }

}
