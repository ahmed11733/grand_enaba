<?php

namespace App\Services\External;

use Pusher\PushNotifications\PushNotifications;

class NotifyTo
{
    public static function send($userType, $id, $data)
    {
        $beamsClient = new PushNotifications(array(

            "instanceId" => config('services.Beams.Beams_Instance_Id'),
            "secretKey" => config('services.Beams.Beams_Secret_key')
        ));
        $userID = $userType . '-' . $id;
        $publishResponse = $beamsClient->publishToUsers(
            array($userID),
            array(
                "fcm" => array(
                    "data" => $data,

                ),
                "apns" => array("aps" => array(
                    "alert" => $data,
                    "sound" => $data['sound'],
                    "badge" => 0,

                    "type" => $data['type'],
                    "target_id" => $data['target_id'],

                )),
                "web" => array(
                    "time_to_live" => 3600,
                    "notification" => $data + [
                        ])
            ));

        return $publishResponse;
    }
}
