<?php

namespace App\Http\Controllers\Admin\Permissions;

use App\DataTables\AdminsDatatable;
use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminsRequest;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\Concerns\Has;
use Spatie\Permission\Models\Role;

class AdminsController extends Controller
{
    public function index(AdminsDatatable $dataTable)
    {

        return $dataTable->render('admin.pages.admins.index');
    }

    public function create()
    {
        abort_if(Gate::denies('create_admins'), 403);
        $roles = Role::where('id', '!=', 1)->get();
        return view('admin.pages.admins.create', compact('roles'));
    }


    public function store(AdminsRequest $request)
    {
        abort_if(Gate::denies('create_admins'), 403);


        $data = $request->validated();
        $data['password'] = Hash::make($request->password);
        $data['account_type'] = Constant::ACCOUNT_TYPE['Admin'];

        $admin = User::create($data);

        if ($request->image) {

            storeImage([
                'value' => $request->image,
                'folderName' => Constant::ADMINS_PROFILE_IMAGES_FOLDER_NAME,
                'model' => $admin,
                'saveInDatabase' => true
            ]);
        }



        $admin->assignRole($request->role);

        return redirect()->route('admin.admins.index')->with('success', 'تم اضافة مدير بنجاح');

    }

    public function show($id)
    {

    }

    public function edit($id)
    {
        abort_if(Gate::denies('edit_admins'), 403);

        $admin = User::whereId($id)->first();
        $adminRole = $admin->roles()->pluck('role_id')->toArray()[0];

        $roles = Role::where('id', '!=', 1)->get();
        return view('admin.pages.admins.edit', compact('roles', 'admin', 'adminRole'));

    }

    public function update(AdminsRequest $request, $id)
    {
        abort_if(Gate::denies('edit_admins'), 403);

        $admintoupdate = User::whereId($id)->first();
        $admintoupdate->name = $request->name;
        $admintoupdate->email = $request->email;


        if ($request->image) {

            if ($admintoupdate->hubFiles()->exists()) {
                deleteImage($admintoupdate->hubFiles[0]->get_folder_file(), $admintoupdate->hubFiles());
            }


            storeImage([
                'value' => $request->image,
                'folderName' => Constant::ADMINS_PROFILE_IMAGES_FOLDER_NAME,
                'model' => $admintoupdate,
                'saveInDatabase' => true
            ]);
        }



        if ($request->password != null) {

            $admintoupdate->password = Hash::make($request->password);

        }
        if ($request->roles) {
            $admintoupdate->roles()->sync($request->role);
        }
        $admintoupdate->save();
        return redirect()->route('admin.admins.index')->with('success', ' تم تعديل المدير بنجاح');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        abort_if(Gate::denies('delete_admins'), 403);
        $oneadmintodelete = User::whereId($id)->with('roles')->first();

        foreach ($oneadmintodelete->roles as $role){
            if ($role->name == 'Super Admin'){
                return redirect()->route('admin.admins.index')->with('danger', __('You cant delete the super admin'));
            }
        }

        $oneadmintodelete->delete();
        return redirect()->route('admin.admins.index')->with('success', __('Admin deleted successfully'));

    }



}
