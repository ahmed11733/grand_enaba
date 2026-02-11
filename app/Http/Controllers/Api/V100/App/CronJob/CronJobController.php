<?php

namespace App\Http\Controllers\Api\V100\App\CronJob;

use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Models\Replacement;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CronJobController extends Controller
{
    public function __invoke(){
            updateReplacementAfterFiveMinutes();
            updateReplacementAfterSixtyMinutes();
//        agentNotificationReminder();
            redirection();
    }




//
//    public function startReplacement()
//    {
//        $replacements = Replacement::where('status' , Constant::REPLACEMENT_STATUS['Coming'])
//            ->where('date', Carbon::now())->get();
//
//        foreach ($replacements as $replacement) {
//            $replacement->update([
//                'status' => Constant::REPLACEMENT_STATUS['Started']
//            ]);
//        }
//
//        return response()->json(['message' => 'Replacement status updated for ' . $replacements->count() . ' replacements.']);
//    }

}
