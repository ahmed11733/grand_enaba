<?php

namespace App\Services\External;

class OneSignal
{
    function sendMessage($data)
    {
        $fields = array(
            'app_id'                        => config('services.onesignal.app_id'),
            "headings"                      => $data['headings'],
            'included_segments'             => isset($data['all_users']) ? array('Subscribed Users') : [],
            'include_external_user_ids'     => $data['external_user_ids'],
            'ios_attachments'               => array(
                "id1" => $data['image'] ?? false,
            ),
            'big_picture'                   => $data['image'] ?? false,
            'content_available'             => true,
            'contents'                      => $data['content'],
            'country'                       => $data['country'] ?? false
        );

        $fields = json_encode($fields);
        // print("\nJSON sent:\n");
        // print($fields);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8',
            'Authorization: Basic ZGFlNzYyNTgtMTYwZi00YzMwLWE2MmUtZWJlM2RkZDMzYjFl'));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        $response = curl_exec($ch);
        curl_close($ch);

        // return $response;
    }
}
