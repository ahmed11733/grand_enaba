<?php

namespace App\Http\Controllers\Api\V100\App\Language;

use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Setting\GetSettingRequest;
use App\Http\Resources\Setting\ContactUsResource;
use App\Http\Resources\Setting\SettingResource;
use App\Models\Country;
use App\Models\Setting;
use App\Services\RespondActive;

class ChangeAppLanguage extends Controller
{
    public function __invoke()
    {
        auth()->user()->update(['mobile_language' => request()->lang]);
        return RespondActive::success('Status changed successfully');
    }
}
