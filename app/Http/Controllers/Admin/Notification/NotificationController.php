<?php

namespace App\Http\Controllers\Admin\Notification;

use App\DataTables\NotificationDataTable;
use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NotificationsRequest;
use App\Models\Notification;
use App\Services\External\Notification as PushNotificationService;
use App\Models\User;

class NotificationController extends Controller
{

    public function index(NotificationDataTable $dataTable)
    {
        return $dataTable->render('admin.pages.notifications.index');
    }

    public function create()
    {
        $users = User::where('account_type', Constant::ACCOUNT_TYPE['User'])->get();
        $agents = User::where('account_type', Constant::ACCOUNT_TYPE['Agent'])->get();
        return view('admin.pages.notifications.create', compact('users', 'agents'));
    }


    public function store(NotificationsRequest $request)
    {

        if (in_array('all', $request->users)) {
            User::all()->each(function ($user) {
                $user->update(['notification_count' => $user->notification_count + 1]);
            });
            PushNotificationService::notifyFor('all',$request);
            return redirect()->back()->with('success', 'done');
        }
        if (in_array('all-users', $request->users)) {
            User::where('account_type', Constant::ACCOUNT_TYPE['User'])->increment('notifications_count');


            PushNotificationService::notifyFor('users', $request);
            return redirect()->back()->with('success', 'done');
        } elseif (in_array('all-agents', $request->users)) {
            User::where('account_type', Constant::ACCOUNT_TYPE['Agent'])->increment('notifications_count');
            PushNotificationService::notifyFor('agents',$request);
            return redirect()->back()->with('success', 'done');
        } else {
            $user = User::whereId($request->users)->first();
            $notifyFor = $user->account_type == Constant::ACCOUNT_TYPE['User'] ? 'users' : 'agents';
            PushNotificationService::notify($notifyFor,
                Constant::NOTIFICATION_TYPE['Admin'],
                [$user->id],
                null,
                $request->ar['title'],
                $request->ar['title'],
                $request->ar['description'],
                $request->en['description']
            );

            return redirect()->back()->with('success', 'done');
        }
    }

    public function show($id)
    {
        //
    }


    public function edit()
    {
    }

    public function update()
    {

    }

    public function destroy($id)
    {
        $notification = Notification::whereId($id)->first();
        $notification->delete();
        return redirect()->back()->with('success', 'done');
    }
}
