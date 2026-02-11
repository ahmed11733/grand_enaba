<?php

namespace App\Http\Controllers\Admin\Agent;

use App\DataTables\AgentDatatable;
use App\DataTables\AgentRequestDatatable;
use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WalletHistory;
use App\Services\External\Notification as PushNotificationService;

class AgentController extends Controller
{
    public function index(AgentDatatable $dataTable)
    {
        return $dataTable->render('admin.pages.agents.index');
    }

    public function show($id)
    {
        $user = User::findOrFail($id);

        $totalPurchases = 0.0;
        $replacements = $user->agentReplacements;
        foreach ($replacements as $replacement) {
            $totalPurchases += $replacement->price;
        }

        $walletHistory = WalletHistory::where('agent_id' , $id)->get();

        return  view('admin.pages.agents.show', compact('user', 'totalPurchases' , 'replacements' , 'walletHistory'));
    }

    public function requests(AgentRequestDatatable $dataTable){
        return $dataTable->render('admin.pages.agents.requests.index');

    }

    public function approve($agent_id){
        $agent = User::find($agent_id);
        $agent->update([
            'verified' => Constant::USER_VERIFIED['Verified']
        ]);

        return redirect()->back();
    }

    public function emptyWallet(User $agent){

        WalletHistory::create([
            'agent_id' => $agent->id,
            'user_id' => auth('admin')->user()->id,
            'amount' => null,
            'ar'        => [
                'text'          => __('Admin has emptied your wallet', [], 'ar'),
            ],
            'en'        => [
                'text'          => __('Admin has emptied your wallet', [], 'en'),
            ],
        ]);


        PushNotificationService::notify('agents',
            Constant::NOTIFICATION_TYPE['Admin'],
            [$agent->id],
            null,
            __('Wallet' , [] , 'ar'),
            __('Admin has emptied your wallet' , [] , 'ar'),
            __('Wallet', [] , 'en'),
            __('Admin has emptied your wallet' , [] , 'en')
        );


        $agent->update([
            'wallet' => 0
        ]);

        return redirect()->back();
    }

}
