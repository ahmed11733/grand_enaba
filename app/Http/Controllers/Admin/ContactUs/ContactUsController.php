<?php

namespace App\Http\Controllers\Admin\ContactUs;


use App\DataTables\ContactUsDataTable;
use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\ContactUs\SetContactUsRequest;
use App\Models\ContactUs;
use App\Services\RespondActive;

class ContactUsController extends Controller
{
    public function index(ContactUsDataTable $dataTable){
        return $dataTable->render('admin.pages.contactUs.index');
    }

    public function destroy($id )
    {
        $contactUs=ContactUs::whereId($id)->first();
        $contactUs->delete();
        return redirect()->back()->with('success', 'done');
    }

}
