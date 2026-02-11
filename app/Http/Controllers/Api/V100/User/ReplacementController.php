<?php

namespace App\Http\Controllers\Api\V100\User;

use App\Events\ChangeReplacementStatusEvent;
use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Replacement\ChangeReplacementStatusRequest;
use App\Http\Requests\Api\V100\Replacement\StoreReplacementRequest;
use App\Http\Resources\Rate\RateResource;
use App\Http\Resources\Replacement\ReplacementResource;
use App\Models\AppSetting;
use App\Models\Rate;
use App\Models\Replacement;
use App\Models\ReplacementStatus;
use App\Models\User;
use App\Services\External\Notification;
use App\Services\RespondActive;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReplacementController extends Controller
{

    public function store(StoreReplacementRequest $request ){

        $agent = User::find($request->agent_id);
        if ($agent->status == Constant::STATUS['Not active']){
            return RespondActive::clientError(__('This agent is not available now'));
        }

        // Check if available duration
        $date = Carbon::parse($request->date)->addHours(2)->addMinutes(59);
        $replacements = Replacement::where('agent_id' , $request->agent_id)
            ->whereIn('id', function ($query) {
                $query->select('replacement_id')
                    ->from('replacement_statuses')
                    ->whereIn('status', [
                        Constant::REPLACEMENT_STATUS['Pending']
                        ,Constant::REPLACEMENT_STATUS['Coming']
                        , Constant::REPLACEMENT_STATUS['Accepted']
                        , Constant::REPLACEMENT_STATUS['Started']
                    ])
                    ->groupBy('replacement_id')
                    ->havingRaw('MAX(updated_at) = (
            SELECT MAX(updated_at)
            FROM replacement_statuses
            WHERE replacement_id = replacements.id
        )');
            })
            ->get();
        foreach ($replacements as $replacement){
            $replacement_date = Carbon::parse($replacement->date);
            if ($date->between($replacement_date ,Carbon::parse($replacement_date)->addHours(2)->addMinutes(59)) ||
                Carbon::parse($request->date)->between($replacement_date ,Carbon::parse($replacement_date)->addHours(2)->addMinutes(59)) ){
                return RespondActive::clientError('Not available!' , $replacement);
            }
        }

        // Calculate replacement price
        $user = auth()->user();

        // Check if user has free Umrah
        if ($user->free_umrah == 2){
            $total_price = 0;
            $user->update(['free_umrah' => 3]);
        }else{
            $replacements_price = AppSetting::where('key' , 'replacements_price')->first()->value;
            $added_price = $agent->distance * AppSetting::where('key' , 'price_per_kilo')->first()->value ;
            $total_price = $replacements_price + $added_price;
        }

        $replacement = Replacement::create([
            'user_id'   => auth()->user()->id,
            'agent_id'  => $request->agent_id,
            'name'      => $request->name,
            'date'      => $request->date,
            'price'     => $total_price
        ]);


      ReplacementStatus::create([
            'replacement_id' => $replacement->id,
            'status' => Constant::REPLACEMENT_STATUS['Pending'],
        ]);

        Notification::notify('agents',
            Constant::NOTIFICATION_TYPE['Replacement'],
            [$replacement->agent_id],
            $replacement->id,
            "Receive new replacement request",
            __( 'A new age request has been received, you must accept or reject it within 5 minutes from now' ,[], 'ar') ,
            __( 'A new age request has been received, you must accept or reject it within 5 minutes from now' ,[], 'en'),
            __( 'A new age request has been received, you must accept or reject it within 5 minutes from now' ,[], 'fr')
        );

        return RespondActive::success('The action ran successfully!', new ReplacementResource($replacement));

    }

    public function show($id){
        $replacement = Replacement::findOrFail($id);
        $rate = Rate::where('replacement_id' , $replacement->id)
            ->first();
        return RespondActive::success('The action ran successfully!', ['replacement' => new ReplacementResource($replacement) , 'rate' => $rate ? new RateResource($rate) : null]);
    }

    public function myReplacements(Request $request){

        if (request()->type == 'current') {
            $replacements = Replacement::where('user_id' , auth()->id())
            ->whereIn('id', function ($query) {
                $query->select('replacement_id')
                    ->from('replacement_statuses')
                    ->whereIn('status', [
                        Constant::REPLACEMENT_STATUS['Pending']
                        ,Constant::REPLACEMENT_STATUS['Coming']
                        , Constant::REPLACEMENT_STATUS['Accepted']
                        , Constant::REPLACEMENT_STATUS['Started']
                    ])
                    ->groupBy('replacement_id')
                    ->havingRaw('MAX(updated_at) = (
            SELECT MAX(updated_at)
            FROM replacement_statuses
            WHERE replacement_id = replacements.id
        )');
            })  ->orderBy('created_at', 'desc')
                ->paginate(10);

        }elseif (request()->type == 'previous'){
            $replacements = Replacement::where('user_id' , auth()->id())
                ->whereIn('id', function ($query) {
                $query->select('replacement_id')
                    ->from('replacement_statuses')
                    ->whereIn('status', [
                        Constant::REPLACEMENT_STATUS['Cancelled']
                        ,Constant::REPLACEMENT_STATUS['Rejected']
                        , Constant::REPLACEMENT_STATUS['Finished']
                    ])
                    ->groupBy('replacement_id')
                    ->havingRaw('MAX(updated_at) = (
            SELECT MAX(updated_at)
            FROM replacement_statuses
            WHERE replacement_id = replacements.id
        )');
            })  ->orderBy('created_at', 'desc')
                ->paginate(10);
        }else{
            return  RespondActive::clientError('Invalid type');
        }

        return RespondActive::success('The action ran successfully!', ReplacementResource::collection($replacements)->response()->getData());
    }

    public function changeStatus(ChangeReplacementStatusRequest $request){

        $replacement = Replacement::find($request->replacement_id);
        $old_status = $replacement->status->status;

        broadcast(new ChangeReplacementStatusEvent($replacement));
       ReplacementStatus::create([
            'replacement_id' => $replacement->id,
            'status' => $request->status,
            'action_by' => $request->action_by
        ]);

        if( $request->status == Constant::REPLACEMENT_STATUS['Coming']){
            Notification::notify('users',
                Constant::NOTIFICATION_TYPE['Replacement'],
                [auth('sanctum')->user()->id],
                $request->replacement_id,
                "Payment confirmed",
                __( 'Mubarak, the payment has been confirmed successfully to perform the Umrah at the specified time, and you can contact the agent through messages' ,[], 'ar') ,
                __( 'Mubarak, the payment has been confirmed successfully to perform the Umrah at the specified time, and you can contact the agent through messages' ,[], 'en'),
                __( 'Mubarak, the payment has been confirmed successfully to perform the Umrah at the specified time, and you can contact the agent through messages' ,[], 'fr')
            );

            Notification::notify('agents',
                Constant::NOTIFICATION_TYPE['Replacement'],
                [$replacement->agent_id],
                $request->replacement_id,
                "Payment confirmed",
                __( 'Mubarak, the payment has been confirmed successfully to perform the Umrah at the specified time, and you can contact the pilgrim' ,[], 'ar'),
                __( 'Mubarak, the payment has been confirmed successfully to perform the Umrah at the specified time, and you can contact the pilgrim' ,[], 'en'),
                __( 'Mubarak, the payment has been confirmed successfully to perform the Umrah at the specified time, and you can contact the pilgrim' ,[], 'fr')
            );
        }elseif ($request->status == Constant::REPLACEMENT_STATUS['Cancelled']){

            if ($old_status != Constant::REPLACEMENT_STATUS['Rejected']){

                Notification::notify('agents',
                    Constant::NOTIFICATION_TYPE['Replacement'],
                    [$replacement->agent_id],
                    $request->replacement_id,
                    "The request sent by the pilgrim has been cancelled",
                    __( 'Sorry, the request has been canceled by the pilgrim' ,[], 'ar') ,
                    __( 'Sorry, the request has been canceled by the pilgrim' ,[], 'en'),
                    __( 'Sorry, the request has been canceled by the pilgrim' ,[], 'fr')
                );
            }


        }elseif ($request->status == Constant::REPLACEMENT_STATUS['Pending']){

            Notification::notify('agents',
                Constant::NOTIFICATION_TYPE['Replacement'],
                [$replacement->agent_id],
                $replacement->id,
                "Receive new replacement request",
                __( 'A new age request has been received, you must accept or reject it within 5 minutes from now' ,[], 'ar') ,
                __( 'A new age request has been received, you must accept or reject it within 5 minutes from now' ,[], 'en'),
                __( 'A new age request has been received, you must accept or reject it within 5 minutes from now' ,[], 'fr')

            );

        }

        return RespondActive::success('Status updated successfully!', new ReplacementResource(Replacement::find($request->replacement_id)));

    }



}
