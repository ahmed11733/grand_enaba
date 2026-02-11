<?php

namespace App\Http\Controllers\Api\V100\App\Setting;

use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Setting\GetSettingRequest;
use App\Http\Resources\Setting\ContactUsResource;
use App\Http\Resources\Setting\SettingResource;
use App\Models\Country;
use App\Models\Setting;
use App\Services\RespondActive;

class GetSettings extends Controller
{
    public function __invoke(GetSettingRequest $request)
    {
        $setting = Setting::with('translations')->where('key' , $request->key)
            ->first();
        
        return RespondActive::success('The action ran successfully!', new SettingResource($setting));
    }
}
