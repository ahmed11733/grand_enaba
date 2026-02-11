<?php

namespace App\Services\External;

use App\Models\Package;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class TapPayment
{
    function pay($data)
    {
        $package = Package::where('id', $data['package_id'])->first();

        $currency = $package->country->translate('en')->currency;

        $country_code = $package->country->country_code;

        $store = (object)[
            'id'    => $data['store_id'],
            'name'  => $data['store_name'] ?: 'Store',
            'phone' => $data['store_phone'],
            'email' => $data['store_email'] ?: 'store@gmail.com',
        ];

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.tap.company/v2/charges",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => "{\"amount\":$package->price,\"currency\":\"$currency\",\"threeDSecure\":true,\"save_card\":false,\"description\":\"Description\",\"statement_descriptor\":\"Sample\",\"metadata\":{\"udf1\":\"test 1\",\"udf2\":\"test 2\"},\"reference\":{\"transaction\":\"txn_$store->id\",\"order\":\"ord_$store->id\"},\"receipt\":{\"email\":false,\"sms\":true},\"customer\":{\"first_name\":\"$store->name\",\"email\":\"$store->email\",\"phone\":{\"country_code\":\"$country_code\",\"number\":\"$store->phone\"}},\"merchant\":{\"id\":\"\"},\"source\":{\"id\":\"src_all\"},\"post\":{\"url\":\"https://sooqmoon.net/store/dashboard/\"},\"redirect\":{\"url\":\"https://sooqmoon.net/store/payment-check/{$store->id}/{$package->id}/\"}}",
            CURLOPT_HTTPHEADER => array(
                "authorization: Bearer ".env('TAP_SK_LIVE'),
                "content-type: application/json"
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);

        return json_decode($response);
    }

    function check($tap_id)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.tap.company/v2/charges/' . $tap_id,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer '.env('TAP_SK_LIVE'),
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);

        return json_decode($response);
    }

    function insert($data)
    {
        DB::transaction(function () use ($data){

            $store = User::find($data['store_id']);

            $store->update([
                'package_id' => $data['package_id']
            ]);

            if ($store->packages) {
                foreach ($store->packages as $package) {
                    $package->pivot->current = 0;
                    $package->pivot->save();
                }
            }

            $store->packages()->attach($data['package_id'], [
                'price'             => $data['package_price'],
                'charge_id'         => $data['charge_id'] ?? false,
                'invoice_number'    => $data['invoice_number'] ?? false,
                'status'            => $data['payment_status'],
                'current'           => $data['current'],
                'expired_at'        => $data['expired_at'],
            ]);
        });
    }
}
