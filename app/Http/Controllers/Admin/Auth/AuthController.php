<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ContactApp;
use App\Models\Order;
use App\Models\Replacement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    protected function guard()
    {
        return auth()->guard('users');
    }

    public function loginForm(){
        if(auth('admin')->user()) {
            return redirect()->route('admin.home');
        }
        return view('admin.auth.login');
    }
    public function forgetPasswordForm(){
        return view('admin.auth.forget-password');
    }
    public function login(Request $request){

        $credentials = array(
            'email' => $request->email,
            'password' =>$request->password
        );

        if (auth('admin')->attempt($credentials)) {
            return redirect()->route('admin.home');
        }
        else{
            return redirect()->route('admin.loginForm')->with('error',__('Email Or Password not correct'));
        }

    }

//    public function forgetPassword(Request $request){
//
//        if (User::where(['account_type'=>'admin','email'=>$request->email])->first()) {
//            return redirect()->back()->with('success',__('admin.email-sent-successfully'));
//
//        }
//        else{
//
//            return redirect()->back()->with('error',__('admin.Wrong email'));
//
//        }
//
//    }
    public function home(){
        $usersCount=User::where(['account_type'=>Constant::ACCOUNT_TYPE['User']])->count();
        $agentsCount=User::where(['account_type'=>Constant::ACCOUNT_TYPE['Agent'],'verified'=>Constant::USER_VERIFIED['Verified']])->count();
        $replacementsCount=Replacement::all()->count();
        $agentsRequestsCount =User::where(['account_type'=>Constant::ACCOUNT_TYPE['Agent'],'verified'=>Constant::USER_VERIFIED['Not verified']])->count();


        // //replacement -pie   'pending','accepted','cancelled', 'coming','rejected''finished' , 'started
        $pendingReplacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Pending']
                ])
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->count();

        $acceptedReplacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Accepted']
                ])
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->count();


        $cancelledReplacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Cancelled']
                ])
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->count();

        $comingReplacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Coming']
                ])
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->count();

        $rejectedReplacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Rejected']
                ])
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->count();

        $finishedReplacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']
                ])
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->count();

        $startedReplacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Started']
                ])
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->count();



        // // weekly profits
        $day6Replacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereDate('replacement_statuses.created_at', Carbon::now()->subDays(6))
            ->where(function ($query) {
                    $query->whereNotExists(function ($subQuery) {
                        $subQuery->select(DB::raw(1))
                            ->from('replacement_statuses AS rs2')
                            ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                            ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                    });
                })
            ->select('replacements.*')
            ->sum('price');

        $day5Replacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereDate('replacement_statuses.created_at', Carbon::now()->subDays(5))
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->sum('price');

        $day4Replacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereDate('replacement_statuses.created_at', Carbon::now()->subDays(4))
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->sum('price');

        $day3Replacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereDate('replacement_statuses.created_at', Carbon::now()->subDays(3))
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->sum('price');

        $day2Replacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereDate('replacement_statuses.created_at', Carbon::now()->subDays(2))
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->sum('price');

        $day1Replacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereDate('replacement_statuses.created_at', Carbon::now()->subDay())
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->sum('price');

        $todayReplacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereDate('replacement_statuses.created_at', Carbon::today())
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->sum('price');

        $totalyWeekProfits = $day6Replacements + $day5Replacements + $day4Replacements + $day3Replacements + $day2Replacements + $day1Replacements + $todayReplacements;

        // monthly profits
        $month6Replacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereRaw('MONTH(replacement_statuses.created_at) = ?', Carbon::now()->subMonths(6)->month)
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->sum('price');

        $month5Replacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereRaw('MONTH(replacement_statuses.created_at) = ?', Carbon::now()->subMonths(5)->month)
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->sum('price');


        $month4Replacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereRaw('MONTH(replacement_statuses.created_at) = ?', Carbon::now()->subMonths(4)->month)
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->sum('price');


        $month3Replacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereRaw('MONTH(replacement_statuses.created_at) = ?', Carbon::now()->subMonths(3)->month)
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->sum('price');


        $month2Replacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereRaw('MONTH(replacement_statuses.created_at) = ?', Carbon::now()->subMonths(2)->month)
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->sum('price');


        $month1Replacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereRaw('MONTH(replacement_statuses.created_at) = ?', Carbon::now()->subMonth()->month)
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->sum('price');

        $currentMonthReplacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereRaw('MONTH(replacement_statuses.created_at) = ?', Carbon::now()->month)
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->sum('price');


        $totalyMonthlyProfits=$month6Replacements+$month5Replacements+$month4Replacements+$month3Replacements+$month2Replacements+$month1Replacements+$currentMonthReplacements;


        // //agents - orders
        $value=0;$value1=0;$value2=0;$value3=0;$value4=0;$value5=0;$value6=0;
        $agentsReplacements6 = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereRaw('MONTH(replacement_statuses.created_at) = ?', Carbon::now()->subMonths(6)->month)
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->get()->groupBy('agent_id')->map->count();
        if($agentsReplacements6)
        {
            foreach ($agentsReplacements6 as $key=>$val){
                $value6+=$val;
            }
        }


        $agentsReplacements5 = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereRaw('MONTH(replacement_statuses.created_at) = ?', Carbon::now()->subMonths(5)->month)
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->get()->groupBy('agent_id')->map->count();
        if($agentsReplacements5)
        {
            foreach ($agentsReplacements5 as $key=>$val){
                $value5+=$val;
            }
        }


        $agentsReplacements4 = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereRaw('MONTH(replacement_statuses.created_at) = ?', Carbon::now()->subMonths(4)->month)
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->get()->groupBy('agent_id')->map->count();
        if($agentsReplacements4)
        {
            foreach ($agentsReplacements4 as $key=>$val){
                $value4+=$val;
            }
        }

        $agentsReplacements3 = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereRaw('MONTH(replacement_statuses.created_at) = ?', Carbon::now()->subMonths(3)->month)
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->get()->groupBy('agent_id')->map->count();
        if($agentsReplacements3)
        {
            foreach ($agentsReplacements3 as $key=>$val){
                $value3+=$val;
            }
        }

        $agentsReplacements2 = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereRaw('MONTH(replacement_statuses.created_at) = ?', Carbon::now()->subMonths(2)->month)
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->get()->groupBy('agent_id')->map->count();
        if($agentsReplacements2)
        {
            foreach ($agentsReplacements2 as $key=>$val){
                $value2+=$val;
            }
        }



        $agentsReplacements1 = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereRaw('MONTH(replacement_statuses.created_at) = ?', Carbon::now()->subMonths(1)->month)
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->get()->groupBy('agent_id')->map->count();
        if($agentsReplacements1)
        {
            foreach ($agentsReplacements1 as $key=>$val){
                $value1+=$val;
            }
        }

        $agentsReplacements = Replacement::join('replacement_statuses', 'replacements.id', '=', 'replacement_statuses.replacement_id')
            ->whereIn('replacement_statuses.status',
                [Constant::REPLACEMENT_STATUS['Finished']])
            ->whereRaw('MONTH(replacement_statuses.created_at) = ?', Carbon::now()->month)
            ->where(function ($query) {
                $query->whereNotExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('replacement_statuses AS rs2')
                        ->whereRaw('replacement_statuses.replacement_id = rs2.replacement_id')
                        ->whereRaw('replacement_statuses.created_at < rs2.created_at');
                });
            })
            ->select('replacements.*')
            ->get()->groupBy('agent_id')->map->count();
        if($agentsReplacements)
        {
            foreach ($agentsReplacements as $key=>$val){
                $value+=$val;
            }
        }


        return view('admin.pages.index',compact('usersCount','agentsCount' , 'replacementsCount' , 'agentsRequestsCount',
                'pendingReplacements' , 'acceptedReplacements' , 'cancelledReplacements' , 'comingReplacements' , 'rejectedReplacements' ,
                'finishedReplacements' , 'startedReplacements' , 'totalyWeekProfits' , 'totalyMonthlyProfits',
            'day6Replacements' ,
            'day5Replacements' ,
            'day4Replacements' ,
            'day3Replacements' ,
            'day2Replacements' ,
            'day1Replacements' ,
            'todayReplacements',
            'month6Replacements',
            'month5Replacements',
            'month4Replacements',
            'month3Replacements',
            'month2Replacements',
            'month1Replacements',
            'currentMonthReplacements',
            'agentsReplacements6' ,
            'agentsReplacements5' ,
            'agentsReplacements4' ,
            'agentsReplacements3' ,
            'agentsReplacements2' ,
            'agentsReplacements1' ,
            'agentsReplacements' ,
            'value','value1','value2','value3','value4','value5','value6'
        ));




    }
    public function logout()
    {
        auth('admin')->logout();
        return redirect()->route('admin.loginForm');
    }

}
