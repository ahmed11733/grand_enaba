<?php

use App\Http\Controllers\Api\V100\App\Auth\AuthController;
use App\Http\Controllers\Api\V100\App\Chat\MessageController;
use App\Http\Controllers\Api\V100\App\ContactUs\ContactUsController;
use App\Http\Controllers\Api\V100\App\Setting\GetSettings;
use App\Http\Controllers\Api\V100\App\Language\ChangeAppLanguage;
use App\Http\Controllers\Api\V100\App\Notification\NotificationController;

use App\Models\AppSetting;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('/v1')->group(function () {

    Route::get('/app-settings', function () {
        // Get the setting from AppSetting model
        $setting = AppSetting::query()->where('key', 'app_maintenance_mode')->first();

        return response()->json([
            'mode' => $setting?->value == 1, // safely get value or null
            'videoLink' => 'https://enabaumrah.com/maintenance.mp4', // replace with your link
        ]);
    });


    // No need auth
    Route::post('authentication', [AuthController::class, 'authentication']);
    Route::get('/settings', GetSettings::class);
    Route::post('/contactUs', [ContactUsController::class, 'store']);
    Route::get('home', [\App\Http\Controllers\Api\V100\User\HomeController::class, 'index']);
    Route::prefix('agent')->controller(\App\Http\Controllers\Api\V100\User\AgentController::class)->group(function () {
        Route::get('/', 'getAllAgents');
        Route::get('/show/{agent_id}', 'show');
    });
    Route::apiResource('notifications', NotificationController::class, ['only' => ['index', 'destroy']]);


    // Cron Job
    Route::get('cron-job', \App\Http\Controllers\Api\V100\App\CronJob\CronJobController::class);

    Route::prefix('auth')->controller(AuthController::class)->group(function () {
        Route::post('social/login', 'socialLogin');
        Route::post('verify_code', 'verifyCode');
        Route::post('send_code', 'sendCode');
    });


    // For both need auth
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::post('profile/update', [\App\Http\Controllers\Api\V100\App\Profile\ProfileController::class, 'update']);
        Route::post('delete-account', [\App\Http\Controllers\Api\V100\App\Profile\ProfileController::class, 'deleteAccount']);
        Route::get('/generate-beams-token', [AuthController::class, 'generateAuthToken']);

        Route::prefix('chat/')->controller(MessageController::class)->group(function () {
            Route::get('chats', 'getChats');
            Route::post('sendMessage', 'setMessage');
            Route::get('messages', 'getChatMessages');
        });

        Route::get('/changeAppLanguage', ChangeAppLanguage::class);

    });


    // User need auth
    Route::middleware(['auth:sanctum', 'accountType:user'])->group(function () {
        Route::post('rate/store', [\App\Http\Controllers\Api\V100\User\RateController::class, 'store']);
        Route::prefix('replacement/')->controller(\App\Http\Controllers\Api\V100\User\ReplacementController::class)->group(function () {
            Route::post('store', 'store');
            Route::get('show/{id}', 'show');
            Route::get('myReplacements', 'myReplacements');
            Route::post('changeStatus', 'changeStatus');
            Route::post('redirection/{replacement}', 'redirection');

        });

    });


    // Agent need auth
    Route::group(['prefix' => 'agent/', 'middleware' => ['auth:sanctum', 'accountType:agent']], function () {
        Route::prefix('home')->controller(\App\Http\Controllers\Api\V100\Agent\HomeController::class)->group(function () {
            Route::get('/', 'index');
            Route::post('/changeStatus', 'changeStatus');
        });

        Route::prefix('replacement/')->controller(\App\Http\Controllers\Api\V100\Agent\ReplacementController::class)->group(function () {
            Route::get('', 'index');
            Route::get('show/{id}', 'show');
            Route::post('changeStatus', 'changeStatus');
            Route::get('myReplacements', 'myReplacements');
        });

        Route::get('/wallet_history', \App\Http\Controllers\Api\V100\Agent\GetWalletHistory::class);

    });


});
