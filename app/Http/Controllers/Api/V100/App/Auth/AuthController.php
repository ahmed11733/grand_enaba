<?php

namespace App\Http\Controllers\Api\V100\App\Auth;

use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Auth\AuthenticationRequest;
use App\Http\Requests\Api\V100\Auth\SendUserConfirmationCodeRequest;
use App\Http\Requests\Api\V100\Auth\SocialLoginUserRequest;
use App\Http\Requests\Api\V100\Auth\VerifyUserConfirmationCodeRequest;
use App\Http\Resources\User\AgentResource;
use App\Http\Resources\User\UserResource;
use App\Models\User;
use App\Models\VerificationCode;
use App\Services\Auth\VerificationService;
use App\Services\External\CometChat;
use App\Services\RespondActive;
use Illuminate\Http\Request;
use Pusher\PushNotifications\PushNotifications;
use Illuminate\Support\Str;


class AuthController extends Controller
{
    public function authentication(AuthenticationRequest $request)
    {
        $user = User::checkUserExist($request->phone)
            ->where('account_type' , $request->account_type)
            ->first();

        if (auth('sanctum')->user()) {
            $user = auth('sanctum')->user();
            $user->update($request->validated());

        }

        else if (!$user){

            if ($request->filled('referral_code')) {
                $referrer = User::where('referral_code', $request->referral_code)->first();

                if ($referrer) {
                    $referredById = $referrer->id;
                }
            }

            $user = User::create($request->validated() + [
                    'account_type'  => $request->account_type,
                    'referral_code' => strtoupper(Str::random(8)),
                    'referred_by'   => $referredById ?? null,
                ]);

            if ($request->profile_image) {

                if ($user->account_type == Constant::ACCOUNT_TYPE['User']){
                    $folderName = Constant::USERS_PROFILE_IMAGES_FOLDER_NAME;
                }else{
                    $folderName = Constant::AGENTS_PROFILE_IMAGES_FOLDER_NAME;
                }

                storeImage([
                    'value'             => $request->profile_image,
                    'folderName'        => $folderName,
                    'model'             => $user,
                    'saveInDatabase'    => true
                ]);

            }

        }


        $user->update([
            'verified'      => Constant::USER_VERIFIED['Not verified'],
            'country_code'  => $request->country_code,
            'name'          => $request->name
        ]);

        if ($request->profile_image) {

            if ($user->hubFiles()->exists()) {
                deleteImage($user->hubFiles[0]->get_folder_file(), $user->hubFiles());
            }


            if ($user->account_type == Constant::ACCOUNT_TYPE['User']){
                $folderName = Constant::USERS_PROFILE_IMAGES_FOLDER_NAME;
            }else{
                $folderName = Constant::AGENTS_PROFILE_IMAGES_FOLDER_NAME;
            }

            storeImage([
                'value'             => $request->profile_image,
                'folderName'        => $folderName,
                'model'             => $user,
                'saveInDatabase'    => true
            ]);
        }


        if ($user->account_type == Constant::ACCOUNT_TYPE['Agent']){
            storeImage([
                'value'             => $request->personal_card_image,
                'folderName'        => Constant::AGENTS_PERSONAL_CARD_IMAGES_FOLDER_NAME,
                'model'             => $user,
                'saveInDatabase'    => true
            ]);
            if ($request->educational_degree_image){
                storeImage([
                    'value'             => $request->educational_degree_image,
                    'folderName'        => Constant::AGENTS_EDUCATIONAL_DEGREE_IMAGES_FOLDER_NAME,
                    'model'             => $user,
                    'saveInDatabase'    => true
                ]);
            }

            return RespondActive::success('Registered successfully , wait for admin verification.');
        }

        try {
            VerificationService::verifyAccount(
                $user->id,
                Constant::VERIFICATION_OBJECTIVE['Verify'],
                Constant::VERIFICATION_INFORMATION_TYPE['Phone'],
                $request->phone,
                $request->country_code
            );
        } catch (\Exception $exception) {
            return RespondActive::clientError(__('Wrong phone number!'));
        }
        return RespondActive::success('Code sent to your phone, activate the account.');
    }

    public function socialLogin(SocialLoginUserRequest $request)
    {
        $user = User::whereSocialMediaProviderId($request->provider_id)->first();

        $message = 'Logged in Successfully';

        if($user) {
            $user->update([
                'verified'                  => Constant::USER_STATUS['Verified'],
                'social_media'              => true,
                'social_media_objective'    => $request->objective,
                'name'                      => $request->name,
                'email'                     => $request->email,
                'phone'                     => $request->phone,
                'social_media_provider_id'  => $request->provider_id,
            ]);
        }

        if (!$user){
            $user = User::create([
                'verified'                  => Constant::USER_STATUS['Not verified'],
                'social_media'              => true,
                'social_media_objective'    => $request->objective,
                'name'                      => $request->name,
                'email'                     => $request->email,
                'phone'                     => $request->phone,
                'social_media_provider_id'  => $request->provider_id,
            ]);

            $message = 'Registered Successfully';
        }

        $user['token'] = $user->createToken("token".$user->id)->plainTextToken;

        return RespondActive::success($message, new UserResource($user));
    }

    public function sendCode(SendUserConfirmationCodeRequest $request)
    {
        $user = User::checkUserExist($request->phone)
            ->first(['id']);

        if (auth('sanctum')->user() && $user){
            return RespondActive::clientError(__('Phone already exists.'));
        }

        try {
            VerificationService::verifyAccount(
                null,
                Constant::VERIFICATION_OBJECTIVE['Verify'],
                Constant::VERIFICATION_INFORMATION_TYPE['Phone'],
                $request->phone,
                $request->country_code
            );
        } catch (\Exception $exception) {
            return RespondActive::clientError(__('Wrong phone number!'));
        }

        return RespondActive::success(__('Code sent successfully.'));
    }

    public function verifyCode(VerifyUserConfirmationCodeRequest $request, CometChat $cometChat)
    {
        $check = VerificationCode::checkCode($request->phone, $request->code, Constant::VERIFICATION_OBJECTIVE['Verify'])->first();

        if (!$check) {
            return RespondActive::clientError('Invalid phone number or code.');
        }

        switch (auth('sanctum')->user()) {
            case true:
                auth('sanctum')->user()->update(['phone' => $request->phone]);
                $user = auth('sanctum')->user();

                break;
            case false:
                $user = User::checkUserExist($request->phone)->first();
                break;
        }


        if ($user->account_type == Constant::ACCOUNT_TYPE['User']) {
            $user->update(['verified' => Constant::USER_VERIFIED['Verified']]);
            $user['token'] = $user->createToken('token' . $user->id)->plainTextToken;
            $check->update(['used' => Constant::VERIFICATION_USED['Used']]);
            $resource = new UserResource($user);
            return RespondActive::success('Verified successfully.', $resource);
        } elseif ($user->account_type == Constant::ACCOUNT_TYPE['Agent'] && $user->verified == Constant::USER_VERIFIED['Verified']) {
            $user['token'] = $user->createToken('token' . $user->id)->plainTextToken;
            $check->update(['used' => Constant::VERIFICATION_USED['Used']]);
            $resource = new AgentResource($user);
            return RespondActive::success('Verified successfully.', $resource);
        } elseif ($user->account_type == Constant::ACCOUNT_TYPE['Agent'] && $user->verified == Constant::USER_VERIFIED['Not verified']) {
            return RespondActive::clientError(__('Please wait for admin verification !'));
        }
    }

    public function logout()
    {
        auth()->user()->tokens()->delete();

        return RespondActive::success('Logged out successfully.');
    }

    public function delete()
    {
        auth()->user()->delete();

        return RespondActive::success('Account deleted successfully.');
    }

    public function generateAuthToken(Request $request)
    {
        $beamsClient = new PushNotifications(array(
            "instanceId" => config('services.Beams.Beams_Instance_Id'),
            "secretKey" => config('services.Beams.Beams_Secret_key')
        ));
        $beamsToken = $beamsClient->generateToken(Constant::ACCOUNT_STRING_TYPE[$request->account_type]."-".auth('sanctum')->user()->id);
        return response()->json($beamsToken);

    }
}
