<?php

namespace App\Http\Controllers\Admin\Setting;

use App\DataTables\SettingDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;
use Illuminate\Support\Facades\URL;

class SettingController extends Controller
{
    public function index($type){
        $setting = Setting::where('key', $type)->with('translation')->first();
        return view('admin.pages.settings.index', compact('setting','type'));

    }

    public function edit($id,$type){
        $setting = Setting::whereId($id)->with('translation')->first();
        return view('admin.pages.settings.edit', compact('setting','type'));
    }

    public function update(SettingRequest $request,$id){
        $settings= Setting::whereId($id)->first();
        $settings->update($request->validated());
        return redirect()->back()->with('success',__('Done successfully'));
    }

}
