<?php

namespace App\Http\Controllers\Admin\Setting;

use App\DataTables\AppSettingDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AppSettingRequest;
use App\Models\AppSetting;

class AppSettingController extends Controller
{
    public function index(AppSettingDataTable $dataTable)
    {
        return $dataTable->render('admin.pages.app-settings.index');
    }

    public function create()
    {
        return view('admin.pages.app-settings.create');
    }

    public function store(AppSettingRequest $request)
    {
        AppSetting::create($request->validated());
        return redirect()->back()->with('success', __('Done successfully'));
    }


    public function edit(AppSetting $appSetting)
    {
        return  view('admin.pages.app-settings.edit', compact('appSetting'));
    }

    public function update(AppSettingRequest $request, AppSetting $appSetting)
    {
        $appSetting->update($request->validated());
        return redirect(route('admin.app-settings.index'))->with('success', __('Done successfully'));
    }

    public function destroy($id)
    {
        $appSetting = AppSetting::findOrFail($id);
        $appSetting->delete();
        return redirect()->back()->with('success', __('Done successfully'));
    }
}
