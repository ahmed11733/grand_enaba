<?php

namespace App\Services\Auth;

use App\Helpers\Constant;
use App\Http\Resources\User\StoreResource;
use App\Models\User;
use App\Models\VerificationCode;
use App\Services\External\TwilioSMS;
use App\Services\External\UltraMessage;

class VerificationService
{

    /**
     * Verification Code User Account.
     * @param $user_id
     * @param $objective ['verify', 'reset']
     * @param $information_type ['phone', 'email']
     * @param $information
     */
    public static function verifyAccount($user_id, $objective, $information_type, $information, $country_code): void
    {

        $activation_code = '1111';

        VerificationCode::updateOrInsert(
            [
                'user_id'           => $user_id,
                'objective'         => $objective,
                'information_type'  => $information_type,
                'information'       => $information,
            ],
            [
                'code'              => $activation_code,
                'used'              => Constant::VERIFICATION_USED['Not used'],
                'expired_at'        => now()->addHour()->toDateTimeString(),
                'created_at'        => now(),
            ]
        );
    }
}
