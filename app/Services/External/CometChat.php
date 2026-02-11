<?php

namespace App\Services\External;

class CometChat
{
    function list($role='moon_users',$status=null)
    {
        $client = new \GuzzleHttp\Client();
        $uri='https://'.env('COMETCHAT_APP_ID').'.api-'.env('COMETCHAT_REGION').'.cometchat.io/v3/users?perPage=600&page=1&withTags=false&role='.$role.($status?'&status='.$status:'');
        $response =
            $client->request('GET',$uri , [
            'body' => '{"permanent":true}',
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'apiKey' => env('COMETCHAT_RESET_API_Key'),
            ],
        ]);

        return json_decode($response->getBody(), true);
    }

    function create($data)
    {
        $client = new \GuzzleHttp\Client();

        $client->request('POST', 'https://'.env('COMETCHAT_APP_ID').'.api-'.env('COMETCHAT_REGION').'.cometchat.io/v3/users', [
            'body' => '{"uid":"'.$data['uid'].'","name":"'.$data['name'].'","avatar":"'.$data['avatar'].'","role":"'.$data['role'].'"}',
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'apiKey' => env('COMETCHAT_RESET_API_Key'),
            ],
        ]);
    }
//,"role:"'.$data['role'].'
    function get($data)
    {
        $client = new \GuzzleHttp\Client();

        $response = $client->request('GET', 'https://'.env('COMETCHAT_APP_ID').'.api-'.env('COMETCHAT_REGION').'.cometchat.io/v3/users/'.$data['uid'].'', [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'apiKey' => env('COMETCHAT_RESET_API_Key'),
            ],
        ]);

        return json_decode($response->getBody(), true);
    }

    function update($data)
    {
        $client = new \GuzzleHttp\Client();

        $client->request('PUT', 'https://'.env('COMETCHAT_APP_ID').'.api-'.env('COMETCHAT_REGION').'.cometchat.io/v3/users/'.$data['uid'].'', [
            'body' => '{"name":"'.$data['name'].'","avatar":"'.$data['avatar'].'"}',
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'apiKey' => env('COMETCHAT_RESET_API_Key'),
            ],
        ]);
    }

    function delete($data)
    {
        $client = new \GuzzleHttp\Client();

        $client->request('DELETE', 'https://'.env('COMETCHAT_APP_ID').'.api-'.env('COMETCHAT_REGION').'.cometchat.io/v3/users/'.$data['uid'].'', [
            'body' => '{"permanent":true}',
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'apiKey' => env('COMETCHAT_RESET_API_Key'),
            ],
        ]);
    }
}
