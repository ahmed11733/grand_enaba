<?php

use App\Helpers\Constant;
use App\Models\Advertisement;
use App\Models\Country;
use App\Models\Replacement;
use App\Models\ReplacementStatus;
use App\Models\Setting;
use App\Models\User;
use App\Services\External\Notification;
use App\Services\RespondActive;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use \Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

if (!function_exists('settings')) {
    function settings($key,$country_id=null)
    {
        cache()->remember('settings', 60 * 60 * 24, function () {
            return new Setting();
        });

        return cache()->get('settings')->where('key', $key)->where('country_id', $country_id)->with('translations')->get();
    }
}

if (!function_exists('slug')) {
    function slug($string, $separator = '-')
    {
        if (is_null($string)) {
            return "";
        }

        // Remove spaces from the beginning and from the end of the string
        $string = trim($string);

        // Lower case everything
        // using mb_strtolower() function is important for non-Latin UTF-8 string | more info: https://www.php.net/manual/en/function.mb-strtolower.php
        $string = mb_strtolower($string, "UTF-8");

        // Make alphanumeric (removes all other characters)
        // this makes the string safe especially when used as a part of a URL
        // this keeps latin characters and arabic charactrs as well
        $string = preg_replace("/[^a-z0-9_\s\-ءاأإآؤئبتثجحخدذرزسشصضطظعغفقكلمنهويةى]#u/", "", $string);

        // Remove multiple dashes or whitespaces
        $string = preg_replace("/[\s-]+/", " ", $string);

        // Convert whitespaces and underscore to the given separator
        $string = preg_replace("/[\s_]/", $separator, $string);

        return $string;
    }
}

function thumbnailImage($image, $options, $filename)
{
    $width = 170;
    $height = 130;

    $image = Image::make($image);

    $image->resize($width, $height)->encode('webp', 50);

    Storage::put('public/' . $options['folderName'] . '/thumbnail/' . $filename, $image);
}

function mediumImage($image, $options, $filename)
{
    $width = 256;
    $height = 170;

    if (isset($options['model']) && class_basename($options['model']) == 'Blog') {
        $width = 338;
        $height = 254;
    }

    if (isset($options['model']) && class_basename($options['model']) == 'Country') {
        $width = 445;
        $height = 230;
    }

    $image = Image::make($image);
    if (isset($options['watermark'])) {
        $imageWidth = $image->width();
        $watermarkSource = Image::make(public_path('logo-watermark.png'));

        $watermarkSize = round(10 * $imageWidth / 50);
        $watermarkSource->resize($watermarkSize, null, function ($constraint) {
            $constraint->aspectRatio();
        });

        $image->insert($watermarkSource, 'bottom-left', 30, 30);
    }

    $image->resize($width, $height)->encode('webp', 90);

    Storage::put('public/' . $options['folderName'] . '/medium/' . $filename, $image);
}

function originalImage($image, $options, $filename)
{
    $width = 1024; // your max width
    $height = 1024; // your max height

    $image = Image::make($image);

    $image->height() > $image->width() ? $width = null : $height = null;

    if (isset($options['watermark'])) {
        $imageWidth = $image->width();
        $watermarkSource = Image::make(public_path('logo-watermark.png'));

        $watermarkSize = round(10 * $imageWidth / 50);
        $watermarkSource->resize($watermarkSize, null, function ($constraint) {
            $constraint->aspectRatio();
        });

        $image->insert($watermarkSource, 'bottom-left', 30, 30);
    }

    $image->resize($width, $height, function ($constraint) {
        $constraint->aspectRatio();
        $constraint->upsize();
    })->encode('webp');

    Storage::put('public/' . $options['folderName'] . '/' . $filename, $image);
}

/**
 * Custom response code, message and data
 * @param array $options => ['image', 'folderName', 'watermark', 'modelType', 'modelId']
 */
if (!function_exists('storeImage')) {
    function storeImage($options)
    {
        $image = $options['value'];
        if (isset($options['base64']) && $options['base64'] == true) {
            $extension = explode('/', explode(':', substr($image, 0, strpos($image, ';')))[1])[1];

            $replace = substr($image, 0, strpos($image, ',') + 1);

            $image = str_replace($replace, '', $image);

            $image = base64_decode(str_replace(' ', '+', $image));

            $hubFile = [
                'bucket_name' => $options['folderName'],
                'extension' => $extension,
                'getMimeType' => 'image/' . $extension,
            ];
        }

        $filename = time() . substr(str_shuffle("0123456789abcdefghijklmnopqrstvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 5) . (isset($options['extension']) ? $options['extension'] : '.webp');

//        thumbnailImage($image, $options, $filename);
//
//        mediumImage($image, $options, $filename);

        originalImage($image, $options, $filename);

        if ($options['saveInDatabase'] == true) {
            if (!isset($options['base64'])) {
                $hubFile = [
                    'bucket_name' => $options['folderName'],
                    'original_name' => $options['value']->getClientOriginalName(),
                    'extension' => $options['value']->extension(),
                    'size' => $options['value']->getSize(),
                    'getMimeType' => $options['value']->getMimeType(),
                ];
            }

            $options['model']->hubFiles()->updateOrCreate($hubFile + ['path' => $filename]);
        }

        return $options['folderName'] . '/' . $filename;
    }
}

if (!function_exists('getImage')) {
    function getImage($value)
    {
        if ($value) {
            return asset('storage/' . $value);
        }
    }
}

if (!function_exists('deleteImage')) {
    function deleteImage($path, $record = null)
    {
        Storage::disk('public')->delete($path);

        if ($record) {
            $record->delete();
        }
    }
}

if (!function_exists('defaultMoonImage')) {
    function defaultMoonImage()
    {
        return getImage(settings(Constant::SETTING_KEYS['Logo'])->first()->image);
    }
}

if (!function_exists('defaultAdminImage')) {
    function defaultAdminImage()
    {
        return '/admin_main/images/user-dummy-img.jpg';
    }
}

if (!function_exists('defaultStoreBackgroundImage')) {
    function defaultStoreBackgroundImage()
    {
        return '/admin_main/images/img-9.jpg';
    }
}

if (!function_exists('defaultProfileBackgroundImage')) {
    function defaultProfileBackgroundImage()
    {
        return '/admin_main/images/profile-bg.jpg';
    }
}

if (!function_exists('defaultStoreImage')) {
    function defaultStoreImage()
    {
        return '/admin_main/images/users/user-dummy-img.jpg';
    }
}

if (!function_exists('defaultMoonImage')) {
    function defaultMoonImage()
    {
        return getImage(settings(Constant::SETTING_KEYS['Logo'])->first()->image);
    }
}

/**
 * Custom response code, message and data
 * @param array $options => ['video', 'folderName', 'modelType', 'modelId']
 */
if (!function_exists('storeVideo')) {
    function storeVideo($options)
    {
        if ($options['value']) {

            $filename = time() . substr(str_shuffle("0123456789abcdefghijklmnopqrstvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 5) . '.mp4';

            Storage::putFileAs('public/' . $options['folderName'], $options['value'], $filename);

            $options['model']->hubFiles()->updateOrCreate([
                'bucket_name' => $options['folderName'],
                'original_name' => $options['value']->getClientOriginalName(),
                'path' => $filename,
                'extension' => $options['value']->extension(),
                'size' => $options['value']->getSize(),
                'getMimeType' => $options['value']->getMimeType(),
            ]);
        }
    }
}
if (!function_exists('storeStoryVideo')) {
    function storeStoryVideo($options)
    {
        if ($options['value']) {

            $filename = time() . substr(str_shuffle("0123456789abcdefghijklmnopqrstvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 5);

            Storage::putFileAs('public/' . $options['folderName'], $options['value'], $filename.'.mp4');
            return $filename;

        }
    }
}

/**
 * Method a query to convert number
 * @return array
 */
if (!function_exists('storeSteps')) {
    function storeSteps()
    {
        switch (auth('store')->user()->store->steps()->count()) {
            case Constant::STORE_REGISTRATION_STEPS['Verify']:
                $percentage = 40;
                break;
            case Constant::STORE_REGISTRATION_STEPS['Package']:
                $percentage = 50;
                break;
            case Constant::STORE_REGISTRATION_STEPS['Main data']:
                $percentage = 60;
                break;
            case Constant::STORE_REGISTRATION_STEPS['Image']:
                $percentage = 70;
                break;
            case Constant::STORE_REGISTRATION_STEPS['Social media']:
                $percentage = 80;
                break;
            case Constant::STORE_REGISTRATION_STEPS['Working hours']:
                $percentage = 90;
                break;
            case Constant::STORE_REGISTRATION_STEPS['Background image']:
                $percentage = 100;
                break;
            default:
                $percentage = 30;
                break;
        }

        return $percentage;
    }
}

/**
 * Method a query to convert number
 * @return array
 */
if (!function_exists('convertNumberOverThousand')) {
    function convertNumberOverThousand($value)
    {
        if ($value >= 1000) {
            return round($value / 1000, 1) . "k";
        } else {
            return $value;
        }
    }
}

/**
 * Method a query to check if Division by zero not accepted
 * @return array
 */
if (!function_exists('divnum')) {
    function divnum($numerator, $denominator)
    {
        return $denominator == 0 ? 0 : ($numerator / $denominator);
    }
}

/**
 * Method a query to calculate increase percentage
 * @return array
 */
if (!function_exists('calculateIncreasePercentage')) {
    function calculateIncreasePercentage($increase, $original)
    {
        return number_format(divnum($increase, $original) * 100, 2);
    }
}

/**
 * Method a query to only get users statistics
 * @return array
 */
if (!function_exists('getStatistics')) {
    function getStatistics(): array
    {
        $usersWeek = User::getUsersStatistics('week')->pluck('countID', 'week');
        $usersMonth = User::getUsersStatistics('month')->pluck('countID', 'month');
        $usersYear = User::getUsersStatistics('year')->pluck('countID', 'year');

        return [
            'usersWeek' => $usersWeek,
            'usersMonth' => $usersMonth,
            'usersYear' => $usersYear,
        ];
    }
}

if (!function_exists('getVisIpAddr')) {

    function getVisIpAddr()
    {

        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } else if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            return $_SERVER['REMOTE_ADDR'];
        }
    }
}


if (!function_exists('ipCountry')) {
    function ipCountry($ip = NULL, $purpose = "location", $deep_detect = TRUE)
    {
        $vis_ip = getVisIPAddr();
        // $vis_ip = '54.93.127.0';


        $ipdat = @json_decode(file_get_contents("https://api.ipgeolocation.io/ipgeo?apiKey=5bb40ee909f342e5973fa4f59ab1290e&ip=" . $vis_ip));
        if ($ipdat) {
            $languages = explode(',', $ipdat->languages);
            if (count($languages) > 0 && substr($languages[0], 0, 2) != 'ar') {
                app()->setLocale('en');
            }
            // elseif(substr($ipdat->languages, 0, 2)!='ar'){
            //     app()->setLocale('en');
            // }

            $country = Country::where(['parent_id' => null, 'active' => 1, 'iso_code' => $ipdat->country_code2])->first();
            if (!$country) {
                $country = Country::whereId(2)->first();
            }
        } else {
            $country = Country::whereId(2)->first();

        }

        return $country;
    }
}


if (!function_exists('defaultMoonImage')) {
    function defaultMoonImage()
    {
        return getImage(settings(Constant::SETTING_KEYS['Logo'])->first()->image);
    }
}

if (!function_exists('ipAddress')) {
    function ipAddress()
    {
        $vis_ip = getVisIPAddr();
        $ipdat = @json_decode(file_get_contents("https://api.ipgeolocation.io/ipgeo?apiKey=5bb40ee909f342e5973fa4f59ab1290e&ip=" . $vis_ip));

        return $ipdat;
    }
}
if (!function_exists('authUserData')) {
    function authAdvertisementData($relation, $from, $to, $table, $month = false, $id=null,$day=null,$type='advertisement')
    {
        if($type=='advertisement') {
            return Advertisement::whereId($id)->withCount([
                $relation => function ($query) use ($from, $to, $month, $table, $day) {
                    $query->when($from && $to, function ($query) use ($from, $to, $table) {
                        searchBetweenTwoDates($query, $from, $to, $table);
                    })
                        ->when($month ?? false, function ($query) use ($table,$month) {
                            returnMonthData($query, $table,$month);
                        })
                        ->when($day != null, function ($query) use ($table, $day) {
                            returnDayData($query, $table, $day);
                        });
                }
            ])
                ->first();
        }
        elseif($type=='store'){

            return  User::whereId(auth()->id())->withCount([
                $relation => function ($query) use ($from, $to, $month, $table, $day,$relation) {
                    $query->when($from && $to, function ($query) use ($from, $to, $table) {
                        searchBetweenTwoDates($query, $from, $to, $table);
                    })
                        ->when($month ?? false, function ($query) use ($table,$month) {
                            returnMonthData($query, $table,$month);
                        })
                        ->when($day != null, function ($query) use ($table, $day,$relation) {
                            returnDayData($query, $table, $day);
                        });
                }
            ])->first();



        }
        else{
            return  User::whereId(auth()->id())->first()->advertisements()->withCount([
                $relation => function ($query) use ($from, $to, $month, $table, $day) {
                    $query->when($from && $to, function ($query) use ($from, $to, $table) {
                        searchBetweenTwoDates($query, $from, $to, $table);
                    })
                        ->when($month, function ($query) use ($table,$month) {
                            returnMonthData($query, $table,$month);
                        })
                        ->when($day != null, function ($query) use ($table, $day) {
                            returnDayData($query, $table, $day);
                        });
                }
            ])->get()->sum($relation.'_count');

        }
    }

    if (!function_exists('searchBetweenTwoDates')) {

        function searchBetweenTwoDates($query, $from, $to, $table)
        {

            $query->when($from && $to, fn($query) => $query->whereBetween($table . '.created_at', [$from, $to]));
        }
    }
    if (!function_exists('returnMonthData')) {

        function returnMonthData($query, $table,$month)
        {
            $query->whereMonth($table . '.created_at', $month);
        }
    }
    if (!function_exists('returnDayData')) {

        function returnDayData($query, $table,$day)
        {
            $query->whereDate($table . '.created_at', $day);
        }
    }
    if (!function_exists('checkData')) {

        function checkData($store_id, $type)
        {
            switch ($type) {
                case 'store_info':
                    if (User::whereId($store_id)->where(['nickname' => null, 'city_id' => null, 'area_id' => null, 'latitude' => 0, 'longitude' => 0, 'address' => null, 'description' => null])->first()) {
                        return false;
                    }
                    return true;
                case 'store_not_required_info':
                    if (User::whereId($store_id)->where(['email' => null, 'website' => null, 'phone' => null, 'whatsapp_phone' => null, 'tax_number' => null])->first()) {
                        return false;
                    }
                    return true;
                case 'categories' :


                    if (count(User::whereId($store_id)->first()->myCategories) > 0) {
                        return true;
                    }

                    return false;

                case 'sub_categories':


                    if (count(User::whereId($store_id)->first()->mySubCategories) > 0) {
                        return true;
                    }

                    return false;
                case 'working_hours':

                    if (User::whereId($store_id)->first()->working_hours) {
                        return true;
                    }

                    return false;

                case 'social_media_links':


                    if (User::whereId($store_id)->first()->social_media_links) {
                        return true;
                    }

                    return false;


            }
        }
    }
    if (!function_exists('checkProgressBar')) {

        function checkProgressBar($store_id)
        {
            $progress=0;
            if(checkData($store_id,'store_info')){
                $progress+=40;
            }
            if(checkData($store_id,'categories')){
                $progress+=20;
            }
            if(checkData($store_id,'sub_categories')){
                $progress+=10;
            }
            if(checkData($store_id,'working_hours')){
                $progress+=10;
            }
            if(checkData($store_id,'social_media_links')){
                $progress+=10;
            }
            if(checkData($store_id,'store_not_required_info')){
                $progress+=10;
            }
            return $progress;

        }
    }
    if (!function_exists('getWeekStartDay')) {

        function getWeekStartDay($previous=false)
        {
            $date = Carbon::now();
            if(($previous==true) ){

                return $date->startOfWeek(Carbon::SATURDAY)->subWeek();
            }
            return $date->startOfWeek(Carbon::SATURDAY);


        }
    }
    if (!function_exists('getRelation')) {

        function getRelation($type)
        {
            switch ($type){
                case 'followers':
                    return 'follower_user';
                case 'advertisements':
                    return 'advertisements';
                case 'stories':
                    return 'stories';
                case 'explores':
                    return 'explores';
                case 'shares' ||  'calls'|| 'chats'|| 'whatsapps'|| 'reports'|| 'blocks'||'views':
                    return 'user_store';
            }

        }
    }

    if (!function_exists('updateReplacementAfterFiveMinutes')) {

        function updateReplacementAfterFiveMinutes()
        {

            $replacements = Replacement::whereIn('id', function ($query) {
                    $query->select('replacement_id')
                        ->from('replacement_statuses')
                        ->whereIn('status', [
                            Constant::REPLACEMENT_STATUS['Pending']
                        ])->where('replacement_statuses.created_at', '<=', Carbon::now()->subMinutes(5))
                        ->groupBy('replacement_id')
                        ->havingRaw('MAX(updated_at) = (
            SELECT MAX(updated_at)
            FROM replacement_statuses
            WHERE replacement_id = replacements.id
        )');
                })  ->orderBy('created_at', 'desc')
                ->get();

            foreach ($replacements as $replacement) {
                ReplacementStatus::create([
                    'replacement_id' => $replacement->id,
                    'status' => Constant::REPLACEMENT_STATUS['Rejected'],
                    'action_by' => $replacement->agent_id
                ]);

                Notification::notify('users',
                    Constant::NOTIFICATION_TYPE['Replacement'],
                    [$replacement->user_id],
                    $replacement->id,
                    "Request has been rejected",
                    __( 'Sorry, your request was rejected by the pilgrims ' ,[], 'ar').$replacement->agent->name. __('Please choose another pilgrim to perform Umrah. Thank you for your understanding.' , [] , 'ar'),
                    __( 'Sorry, your request was rejected by the pilgrims ' ,[], 'en').$replacement->agent->name. __('Please choose another pilgrim to perform Umrah. Thank you for your understanding.' , [] , 'en')
                );

                Notification::notify('agents',
                    Constant::NOTIFICATION_TYPE['Replacement'],
                    [$replacement->agent_id],
                    $replacement->id,
                    "Replacement acceptance time out",
                    __( 'Replacement acceptance time out' ,[], 'ar') ,
                    __( 'Replacement acceptance time out' ,[], 'en')
                );


            }

            return response()->json(['message' => 'Replacement status updated for ' . $replacements->count() . ' replacements.']);
        }
    }

    if (!function_exists('updateReplacementAfterSixtyMinutes')) {

        function updateReplacementAfterSixtyMinutes()
        {
            $replacements = Replacement::whereIn('id', function ($query) {
                $query->select('replacement_id')
                    ->from('replacement_statuses')
                    ->whereIn('status', [
                        Constant::REPLACEMENT_STATUS['Accepted']
                    ])->where('replacement_statuses.created_at', '<=', Carbon::now()->subMinutes(60))
                    ->groupBy('replacement_id')
                    ->havingRaw('MAX(updated_at) = (
            SELECT MAX(updated_at)
            FROM replacement_statuses
            WHERE replacement_id = replacements.id
        )');
            })  ->orderBy('created_at', 'desc')
                ->get();


            foreach ($replacements as $replacement) {

                ReplacementStatus::create([
                    'replacement_id' => $replacement->id,
                    'status' => Constant::REPLACEMENT_STATUS['Cancelled'],
                    'action_by' => $replacement->user->id
                ]);

                    Notification::notify('users',
                        Constant::NOTIFICATION_TYPE['Replacement'],
                        [$replacement->user_id],
                        $replacement->id,
                        "The Umrah request has been cancelled",
                        __( 'The Umrah request was canceled for not confirming the payment of the service within an hour. We apologize to you' ,[], 'ar'),
                        __( 'The Umrah request was canceled for not confirming the payment of the service within an hour. We apologize to you' ,[], 'en')
                    );

            }

            return response()->json(['message' => 'Replacement status updated for ' . $replacements->count() . ' replacements.']);
        }
    }

    if (!function_exists('redirection')) {

        function redirection()
        {
                // Get rejected replacements
            $replacements = Replacement::whereIn('id', function ($query) {
                $query->select('replacement_id')
                    ->from('replacement_statuses')
                    ->whereIn('status', [
                        Constant::REPLACEMENT_STATUS['Rejected']
                    ])->where('replacement_statuses.created_at', '<=', Carbon::now()->subMinutes(1))
                    ->groupBy('replacement_id')
                    ->havingRaw('MAX(updated_at) = (
            SELECT MAX(updated_at)
            FROM replacement_statuses
            WHERE replacement_id = replacements.id
        )');
            })  ->orderBy('created_at', 'desc')
                ->get();



            $action_by_ids = [];
            $replacement_statuses = ReplacementStatus::where('replacement_id' , 63)
                ->where('status' , Constant::REPLACEMENT_STATUS['Rejected'])
            ->get();
            foreach ($replacement_statuses as $status){
                if ($status->action_by != null){
                    $action_by_ids[] = $status->action_by ;
                }
            }
//            dd($action_by_ids);




            foreach ($replacements as $replacement) {
                // Get Ids of Agents who reject this replacement before to avoid redirect to them again
                $replacement_statuses = ReplacementStatus::where('replacement_id' , $replacement->id)
                        ->where('status' , Constant::REPLACEMENT_STATUS['Rejected'])
                        ->get();
                $action_by_ids = [];
                    foreach ($replacement_statuses as $status){
                        if ($status->action_by != null){
                            $action_by_ids[] = $status->action_by ;
                        }
                     }

                    if (count($action_by_ids) >= 3){

                        ReplacementStatus::create([
                            'replacement_id' => $replacement->id,
                            'status' => Constant::REPLACEMENT_STATUS['Cancelled'],
                        ]);

                        Notification::notify('users',
                            Constant::NOTIFICATION_TYPE['Replacement'],
                            [$replacement->user_id],
                            $replacement->id,
                            "Your Umrah request was canceled",
                            __( 'Sorry, the request has been canceled' ,[], 'ar') ,
                            __( 'Sorry, the request has been canceled' ,[], 'en')
                        );
                        return;
                    }

                    // Get recommended agent
                    $recommended_agent = User::where('account_type', Constant::ACCOUNT_TYPE['Agent'])
                        ->whereNotIn('id', $action_by_ids)
                        ->where('status', Constant::STATUS['Active'])
                        ->where('avg_rate', '>', 2)
                        ->whereDoesntHave('agentReplacements', function ($query) use ($replacement) {
                            $query->whereBetween('date', [Carbon::parse($replacement->date), Carbon::parse($replacement->date)->addHours(3)]);
                        })
                        ->orderBy('distance', 'desc')
                        ->first();

                    if ($recommended_agent == null){
                        ReplacementStatus::create([
                            'replacement_id' => $replacement->id,
                            'status' => Constant::REPLACEMENT_STATUS['Cancelled'],
                        ]);

                        Notification::notify('users',
                            Constant::NOTIFICATION_TYPE['Replacement'],
                            [$replacement->user_id],
                            $replacement->id,
                            "Your Umrah request was canceled",
                            __( 'Sorry, the request has been canceled' ,[], 'ar') ,
                            __( 'Sorry, the request has been canceled' ,[], 'en')
                        );
                        return;
                    }

                    // Redirect the replacement to another agent with update its status
                    $replacement->update([
                        'agent_id' => $recommended_agent ? $recommended_agent->id : null
                    ]);
                    ReplacementStatus::create([
                        'replacement_id' => $replacement->id,
                        'status' => Constant::REPLACEMENT_STATUS['Pending'],
                    ]);

                Notification::notify('users',
                    Constant::NOTIFICATION_TYPE['Replacement'],
                    [$replacement->user_id],
                    $replacement->id,
                    "Redirection",
                    __( 'You replacement have been redirected to another agent' ,[], 'ar'),
                __( 'You replacement have been redirected to another agent' ,[], 'en')
                );

                Notification::notify('agents',
                    Constant::NOTIFICATION_TYPE['Replacement'],
                    [$replacement->agent_id],
                    $replacement->id,
                    "Receive new replacement request",
                    __( 'A new age request has been received, you must accept or reject it within 5 minutes from now' ,[], 'ar') ,
                    __( 'A new age request has been received, you must accept or reject it within 5 minutes from now' ,[], 'en')
                );


            }


        }
    }


    if (!function_exists('agentNotificationReminder')) {

        function agentNotificationReminder()
        {
            $replacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
                ->where('replacement_statuses.status',Constant::REPLACEMENT_STATUS['Coming'])
                ->where(function ($query) {
                    $query->whereNotExists(function ($subQuery) {
                        $subQuery->select(DB::raw(1))
                            ->from('replacement_statuses AS rs2')
                            ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                            ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                    });
                })
                ->select('replacements.*')
                ->get();

            foreach ($replacements as $replacement) {
                $created_at = Carbon::parse($replacement->created_at);
                $today = Carbon::today();

                if ($created_at->day ==  $today->day) {
                    Notification::notify('agents',
                        Constant::NOTIFICATION_TYPE['Replacement'],
                        [$replacement->agent_id],
                        $replacement->id,
                        "You have a request to execute a deputation today",
                        __('We remind you that you have a request to delegate today to the pilgrimage ',[],'ar').$replacement->user->name.__(' please adhere to the agreed date for the performance of the delegation.',[],'ar'),
                        __('We remind you that you have a request to delegate today to the pilgrimage ',[],'en').$replacement->user->name.__(' please adhere to the agreed date for the performance of the delegation.',[],'en')
                    );
                }
            }


        }
    }


}
