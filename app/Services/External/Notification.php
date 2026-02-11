<?php

namespace App\Services\External;

use App\Helpers\Constant;
use App\Models\Notification as NotificationModel;
use App\Models\PersonalFirebaseToken;
use App\Models\Replacement;
use App\Models\User;
use App\Services\External\NotifyTo;

class Notification
{
    /**
     * Method a query to only notify users
     * @param  $notify_type
     * @param  $user_id
     * @param  $package_id
     * @param  $title
     * @param  $body
     * @return void
     */

    public static function notify(
        $user_type,
        $notify_type, $users_id,
        $target_id, $title, $body, $body_en = '',$body_fr = '',
        $name = '', $message = '',
        $messageObject = null): void
    {
        if (count($users_id) > 0) {

            foreach ($users_id as $user_id) {
                if ($notify_type != Constant::NOTIFICATION_TYPE['Message']) {
                    $notification = \App\Models\Notification::create([
                        'user_type' => $user_type,
                        'user_id' => $user_id,
                        'type' => $notify_type,
                        'target_id' => $target_id,
                    ]);

                    $notification->translateOrNew('ar')->title          = __($title, [], 'ar');
                    $notification->translateOrNew('en')->title          = __($title, [], 'en');
                    $notification->translateOrNew('fr')->title          = __($title, [], 'fr');
                    $notification->translateOrNew('ar')->description    = $body;
                    $notification->translateOrNew('en')->description    = $body_en ;
                    $notification->translateOrNew('fr')->description    = $body_fr ;

                    $notification->save();
                    $user=User::whereId($user_id)->first();
                    $user->update(['notifications_count'=>($user->notifications_count+1)]);
                }

//                dd($user->mobile_language);
//                dd($notification->translateOrNew('fr')->title);
                $data = [
                    'type' => $notify_type,
                    'target_id' => (int)$target_id,
                    'title' =>
                                $notify_type == Constant::NOTIFICATION_TYPE['Message'] ?
                                $title :
                                $notification->translateOrNew($user->mobile_language)->title,


                    'body' =>
                                $notify_type == Constant::NOTIFICATION_TYPE['Message'] ?
                                $body :
                                $notification->translateOrNew($user->mobile_language)->description,
                    'sound' => $title=='new-order-title'?'ringing.wav':'default',

                ];

                if ($notify_type == Constant::NOTIFICATION_TYPE['Message']) {
                    $data['message-details'] = $messageObject;
                    $data['user_id'] = auth()->id();
                }

                NotifyTo::send($user_type, $user_id, $data);
            }
        }
    }
    public static function notifyFor(
        $interest,
        $request): void
    {
//        dd($request);
        $notification = NotificationModel::create([
            'user_id' => null,
            'type' => Constant::NOTIFICATION_TYPE['Admin'],
            'all_users' => $interest == 'users' || $interest == 'all'  ? Constant::YES_NO['Yes'] : Constant::YES_NO['No'],
            'all_agents' => $interest == 'agents' || $interest == 'all' ? Constant::YES_NO['Yes'] : Constant::YES_NO['No'],
        ]);
//        dd($request->ar['title']);

        $notification->translateOrNew('ar')->title =  $request->ar?$request->ar['title']:null;
        $notification->translateOrNew('en')->title = $request->en?$request->en['title']:null;

        $notification->translateOrNew('ar')->description = $request->ar?$request->ar['description']:null;
        $notification->translateOrNew('en')->description = $request->en?$request->en['description']:null;

        $notification->translateOrNew('fr')->title = $request->fr?$request->fr['title']:null;
        $notification->translateOrNew('fr')->description = $request->fr?$request->fr['description']:null;

        $notification->save();
        $data = [
            'type' => $interest,
            'target_id' => 0,
            'title' =>   $request->ar?$request->ar['title']:null,
            'body' =>   $request->ar?$request->ar['description']:null,
            'sound' =>'default',

        ];
        NotifyFor::send($interest,$data);

    }


}
