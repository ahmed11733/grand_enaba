<?php

namespace App\Services\Agent;

use App\Helpers\Constant;
use App\Models\User;

class AgentService
{

    public static function agentsBasedOnParameters($data)
    {
        $agents = User::where('account_type' , Constant::ACCOUNT_TYPE['Agent'])
            ->where('verified' , Constant::USER_VERIFIED['Verified'])
            ->with('rate')
            ->when($data['search'] ?? false, function ($query) use ($data) {
                $query->where('name', 'like', '%' . $data['search'] . '%');
            })
            ->when($data['orderByKey'] ?? false && $data['orderBySort'] ?? false, function ($query) use($data) {
                $query->orderBy($data['orderByKey'], $data['orderBySort']);
            });
        if ($data['paginate'] ?? false) {
            return $agents->paginate($data['limit']);
        }

        return $agents->take($data['limit'])->get();
    }

}
