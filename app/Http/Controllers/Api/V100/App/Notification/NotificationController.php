<?php

namespace App\Http\Controllers\Api\V100\App\Notification;

use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Http\Resources\Notification\NotificationResource;
use App\Models\Notification;
use App\Services\RespondActive;
use Carbon\Carbon;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum')->only('destroy');
    }

    public function index(Request $request)
    {
        switch (auth('sanctum')->check()) {

            case true:
                if (auth('sanctum')->user()->account_type == Constant::ACCOUNT_TYPE['User']){
                    $notifications = Notification::query()
                        ->where('created_at','>=',auth('sanctum')->user()->created_at)
                        ->where('all_users' ,  Constant::YES_NO['Yes'] )
                        ->orWhere('user_id' , auth('sanctum')->user()->id);

                }else{
                    $notifications = Notification::query()
                        ->where('created_at','>=',auth('sanctum')->user()->created_at)
                        ->where('all_agents' ,  Constant::YES_NO['Yes'] )
                        ->orWhere('user_id' , auth('sanctum')->user()->id);
                }
//                $notifications = Notification::query()
//                    ->where('created_at','>=',auth('sanctum')->user()->created_at)
//                    ->where('all_users' , auth('sanctum')->user()->account_type == Constant::ACCOUNT_TYPE['User'] ?  Constant::YES_NO['Yes'] : Constant::YES_NO['No'] )
//                    ->orWhere('all_agents' , auth('sanctum')->user()->account_type == Constant::ACCOUNT_TYPE['Agent'] ?  Constant::YES_NO['Yes'] : Constant::YES_NO['No'] )
//                    ->orWhere('user_id' , auth('sanctum')->user()->id);

                break;
            case false:
                $notifications = Notification::where('all_users', Constant::YES_NO['Yes'])->where('created_at','>=',Carbon::now());
        }

        $notifications = NotificationResource::collection(($notifications)->latest('id')->paginate())->response()->getData();

        return RespondActive::success('The action ran successfully!', $notifications);
    }

    public function destroy(Notification $notification)
    {
        $notification->delete();

        return RespondActive::success('The action ran successfully!');
    }
}
