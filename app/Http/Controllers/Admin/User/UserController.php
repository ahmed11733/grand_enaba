<?php

namespace App\Http\Controllers\Admin\User;

use App\DataTables\UserDatatable;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\UserCoupons;
use PhpOffice\PhpSpreadsheet\Calculation\Financial\Coupons;

class UserController extends Controller
{
    public function index(UserDatatable $dataTable)
    {
        return $dataTable->render('admin.pages.users.index');
    }

    public function show($id)
    {
        $user = User::findOrFail($id);

        $totalPurchases = 0.0;
        $replacements = $user->userReplacements;
        foreach ($replacements as $replacement) {
            $totalPurchases += $replacement->price;
        }

        return  view('admin.pages.users.show', compact('user', 'totalPurchases' , 'replacements'));
    }

    public function giveFreeUmrah($id)
    {
        $user = User::findOrFail($id);

        // Update user's free Umrah status
        $user->update(['free_umrah' => 2]);

        return redirect()->back()->with('success', 'تم إعطائه العمرة المجانية بنجاح');
    }
}
