<?php
use App\Http\Controllers\Admin\Auth\AuthController;
use App\Http\Controllers\Admin\ContactUs\ContactUsController;
use App\Http\Controllers\Admin\Setting\SettingController;
use App\Http\Controllers\Admin\Setting\AppSettingController;
use App\Http\Controllers\Admin\User\UserController;
use App\Http\Controllers\Admin\Agent\AgentController;
use App\Http\Controllers\Admin\Replacement\ReplacementController;
use App\Http\Controllers\Admin\Permissions\RolesController;
use App\Http\Controllers\Admin\Permissions\AdminsController;
use App\Http\Controllers\Admin\Notification\NotificationController;



Route::prefix('/admin')->as('admin.')->group(function () {

    Route::get('loginForm', [AuthController::class, 'loginForm'])->name('loginForm');
    Route::get('forget-password', [AuthController::class, 'forgetPasswordForm'])->name('forget-password');
    Route::post('forget-password', [AuthController::class, 'forgetPassword'])->name('submit.forget-password');
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('login', [AuthController::class, 'login'])->name('login');

    Route::middleware('auth:admin')->group(function () {

        Route::get('home', [AuthController::class, 'home'])->name('home');

        Route::group(['prefix' => 'users', 'as' => 'users.'], function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/show/{id}', [UserController::class, 'show'])->name('show');
            Route::post('/{id}/give-free-umrah', [UserController::class, 'giveFreeUmrah'])->name('giveFreeUmrah');
        });

        Route::group(['prefix' => 'agents', 'as' => 'agents.'], function () {
            Route::get('/', [AgentController::class, 'index'])->name('index');
            Route::get('/show/{id}', [AgentController::class, 'show'])->name('show');
            Route::get('/requests', [AgentController::class, 'requests'])->name('requests');
            Route::get('/approve/{agent_id}', [AgentController::class, 'approve'])->name('approve');
            Route::get('/emptyWallet/{agent}', [AgentController::class, 'emptyWallet'])->name('emptyWallet');
        });

        Route::group(['prefix' => 'replacements', 'as' => 'replacements.'], function () {
            Route::get('/', [ReplacementController::class, 'index'])->name('index');
            Route::get('/show/{replacement}', [ReplacementController::class, 'show'])->name('show');
            Route::get('/destroy/{replacement}', [ReplacementController::class, 'destroy'])->name('destroy');
            Route::post('/changeStatus', [ReplacementController::class, 'changeStatus'])->name('changeStatus');
        });


        Route::resource('app-settings',AppSettingController::class)->except('destroy');
        Route::get('app-settings/destroy/{id}', [AppSettingController::class, 'destroy'])->name('app-settings.destroy');

        Route::group(['prefix' => 'contactUs', 'as' => 'contactUs.'], function () {
            Route::get('/', [ContactUsController::class, 'index'])->name('index');
            Route::get('/destroy/{id}', [ContactUsController::class, 'destroy'])->name('destroy');
        });

        Route::group(['prefix' => 'settings', 'as' => 'settings.'], function () {
            Route::get('/{type}', [SettingController::class, 'index'])->name('index');
            Route::get('/edit/{id}/{type}', [SettingController::class, 'edit'])->name('edit');
            Route::post('/update/{id}', [SettingController::class, 'update'])->name('update');

        });

        Route::resource('roles',RolesController::class)->except('destroy');
        Route::get('roles/destroy/{id}', [RolesController::class, 'destroy'])->name('roles.destroy');

        Route::resource('admins',AdminsController::class)->except('destroy');
        Route::get('admins/destroy/{id}', [AdminsController::class, 'destroy'])->name('admins.destroy');

        Route::resource('all-notifications', NotificationController::class)->except('destroy');
        Route::get('all-notifications/destroy/{id}', [NotificationController::class, 'destroy'])->name('all-notifications.destroy');



    });
});
