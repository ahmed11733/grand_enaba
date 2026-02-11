<?php

namespace App\Http\Controllers\Api\V100\Agent;

use App\Events\ChangeReplacementStatusEvent;
use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Replacement\ChangeReplacementStatusRequest;
use App\Http\Requests\Api\V100\Replacement\StoreReplacementRequest;
use App\Http\Resources\Rate\RateResource;
use App\Http\Resources\Replacement\ReplacementResource;
use App\Models\Rate;
use App\Models\Replacement;
use App\Models\ReplacementStatus;
use App\Models\WalletHistory;
use App\Services\External\Notification;
use App\Services\RespondActive;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ReplacementController extends Controller
{

    public function index(){
//        $replacements = Replacement::where('agent_id', auth('sanctum')->user()->id)
//            ->join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
//            ->whereIn('replacement_statuses.status',
//                [Constant::REPLACEMENT_STATUS['Pending']
//                ])
//            ->where(function ($query) {
//                $query->whereNotExists(function ($subQuery) {
//                    $subQuery->select(DB::raw(1))
//                        ->from('replacement_statuses AS rs2')
//                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
//                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
//                });
//            })
//            ->select('replacements.*')
//            ->orderBy('created_at', 'desc')
//            ->paginate(10);


        $replacements = Replacement::where('agent_id' , auth()->id())
            ->whereIn('id', function ($query) {
                $query->select('replacement_id')
                    ->from('replacement_statuses')
                    ->whereIn('status', [
                         Constant::REPLACEMENT_STATUS['Pending']
                    ])
                    ->groupBy('replacement_id')
                    ->havingRaw('MAX(updated_at) = (
            SELECT MAX(updated_at)
            FROM replacement_statuses
            WHERE replacement_id = replacements.id
        )');
            })  ->orderBy('created_at', 'desc')
            ->paginate(10);
        return RespondActive::success('The action ran successfully!', ReplacementResource::collection($replacements)->response()->getData());
    }


    public function show($id){
        $replacement = Replacement::findOrFail($id);
        $rate = Rate::where('agent_id' , $replacement->agent_id)
            ->where('user_id' , $replacement->user_id)
            ->where('replacement_id' , $replacement->id)
            ->first();
        return RespondActive::success('The action ran successfully!', ['replacement' => new ReplacementResource($replacement) , 'rate' => $rate ? new RateResource($rate) : null]);
    }


    public function changeStatus(ChangeReplacementStatusRequest $request){
        Storage::disk('local')->put('emma', 'str: '.(json_encode($request->header())));


        $replacement = Replacement::find($request->replacement_id);
        $old_status = $replacement->status->status;

        broadcast(new ChangeReplacementStatusEvent($replacement));
        $replacement->status->create([
            'replacement_id' => $replacement->id,
            'status' => $request->status,
            'action_by' => $request->status == Constant::REPLACEMENT_STATUS['Rejected'] ? $replacement->agent_id : $request->action_by
        ]);

//        return $replacement

//return $x;
        if( $old_status == Constant::REPLACEMENT_STATUS['Accepted'] &&
            $request->status == Constant::REPLACEMENT_STATUS['Cancelled']){
            Notification::notify('users',
                Constant::NOTIFICATION_TYPE['Replacement'],
                [$replacement->user_id],
                $request->replacement_id,
                "The Umrah request has been cancelled",
                __( 'Your Umrah request was canceled on ' ,[], 'ar').$replacement->status->created_at->format('Y-m-d'). __(' from the pilgrimage, before the payment process was confirmed.' , [] , 'ar'),
                __( 'Your Umrah request was canceled on ' ,[], 'en').$replacement->status->created_at->format('Y-m-d'). __(' from the pilgrimage, before the payment process was confirmed.' , [] , 'en'),
                __( 'Your Umrah request was canceled on ' ,[], 'ar').$replacement->status->created_at->format('Y-m-d'). __(' from the pilgrimage, before the payment process was confirmed.' , [] , 'fr')
            );
        }elseif ($request->status == Constant::REPLACEMENT_STATUS['Accepted']){
            Notification::notify('users',
                Constant::NOTIFICATION_TYPE['Payment'],
                [$replacement->user_id],
                $request->replacement_id,
                "Umrah request accepted",
                __( 'Mubarak, the Umrah request has been accepted by the pilgrims ' ,[], 'ar').auth('sanctum')->user()->name . __('Please confirm the payment of ' , [] , 'ar') . $replacement->price . __('SAR within an hour from now' , [] , 'ar'),
                __( 'Mubarak, the Umrah request has been accepted by the pilgrims ' ,[], 'en').auth('sanctum')->user()->name . __('Please confirm the payment of ' , [] , 'en') . $replacement->price . __('SAR within an hour from now' , [] , 'en'),
                __( 'Mubarak, the Umrah request has been accepted by the pilgrims ' ,[], 'en').auth('sanctum')->user()->name . __('Please confirm the payment of ' , [] , 'en') . $replacement->price . __('SAR within an hour from now' , [] , 'fr')
            );
        }elseif ($request->status == Constant::REPLACEMENT_STATUS['Rejected']){
            Notification::notify('users',
                Constant::NOTIFICATION_TYPE['Replacement'],
                [$replacement->user_id],
                $request->replacement_id,
                "Request has been rejected",
                __( 'Sorry, your request was rejected by the pilgrims ' ,[], 'ar').auth('sanctum')->user()->name . __('Please choose another pilgrim to perform Umrah. Thank you for your understanding.' , [] , 'ar'),
                __( 'Sorry, your request was rejected by the pilgrims ' ,[], 'en').auth('sanctum')->user()->name . __('Please choose another pilgrim to perform Umrah. Thank you for your understanding.' , [] , 'en'),
                __( 'Sorry, your request was rejected by the pilgrims ' ,[], 'en').auth('sanctum')->user()->name . __('Please choose another pilgrim to perform Umrah. Thank you for your understanding.' , [] , 'fr')
            );
        }elseif ($request->status == Constant::REPLACEMENT_STATUS['Finished']){
            auth('sanctum')->user()->update([
                'wallet' => auth()->user()->wallet + $replacement->price,
                'replacements_count' => auth()->user()->replacements_count + 1
            ]);
            $wallet_text_ar = "تم اضافه ".$replacement->price." جنيه في محفظتك نتيجة لإتمام العمره ";
            $wallet_text_en =  $replacement->price ." pounds have been added for finishing the replacement.";

            WalletHistory::create([
                'agent_id' => auth()->user()->id,
                'user_id' => $replacement->user_id,
                'amount' => $replacement->price,
                'ar'        => [
                    'text'          => $wallet_text_ar,
                ],
                'en'        => [
                    'text'          => $wallet_text_en,
                ],
            ]);

            Notification::notify('users',
                Constant::NOTIFICATION_TYPE['Replacement'],
                [$replacement->user_id],
                $request->replacement_id,
                "Umrah is over",
                __( 'Umrah has been completed by the pilgrim ' ,[], 'ar').auth('sanctum')->user()->name . __(' in the fullest way, may Allah accept from us and your good deeds.' , [] , 'ar') ,
                __( 'Umrah has been completed by the pilgrim ' ,[], 'en').auth('sanctum')->user()->name . __(' in the fullest way, may Allah accept from us and your good deeds.' , [] , 'en'),
                __( 'Umrah has been completed by the pilgrim ' ,[], 'fr').auth('sanctum')->user()->name . __(' in the fullest way, may Allah accept from us and your good deeds.' , [] , 'fr')
            );

        }elseif ($request->status == Constant::REPLACEMENT_STATUS['Started']){
            Notification::notify('users',
                Constant::NOTIFICATION_TYPE['Replacement'],
                [$replacement->user_id],
                $request->replacement_id,
                "Umrah is starting now",
                __( 'The Umrah has started, now you can follow the agent movements' ,[], 'ar'),
                __( 'The Umrah has started, now you can follow the agent movements' ,[], 'en'),
                __( 'The Umrah has started, now you can follow the agent movements' ,[], 'fr')
            );
        }

        // Wallet History
        return RespondActive::success('Status updated successfully!', new ReplacementResource(Replacement::find($request->replacement_id)));

    }

    public function myReplacements(Request $request){

        if ($request->type == 'current'){
            $replacements = Replacement::where('agent_id' , auth('agent')->id())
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
        }else{
            $replacements = Replacement::where('agent_id' , auth('agent')->id())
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
        }

        return RespondActive::success('The action ran successfully!', ReplacementResource::collection($replacements)->response()->getData());
    }


}
