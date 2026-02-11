<?php

namespace App\Http\Controllers\Admin\Permissions;

use App\DataTables\RolesDatatable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoleRequest;
use Spatie\Permission\Models\Role;

class RolesController extends Controller
{
    public function index(RolesDatatable $dataTable)
    {
        return $dataTable->render('admin.pages.roles.index');
    }

    public function create()
    {
        return view('admin.pages.roles.create');
    }

    public function store(RoleRequest $request)
    {

        $role = Role::create([
            'name' => $request->name
        ]);

        $role->givePermissionTo($request->permissions);

        return redirect()->route('admin.roles.index')->with('success', __('Role added successfully'));
    }

    public function edit(Role $role)
    {

        return view('admin.pages.roles.edit', compact('role'));
    }

    public function update(RoleRequest $request, Role $role)
    {

        $role->update([
            'name' => $request->name
        ]);

        $role->syncPermissions($request->permissions);

        return redirect()->route('admin.roles.index')->with('success', __('Role updated successfully'));
    }

    public function destroy($id)
    {
        $role = Role::whereId($id)->first();
        $role->delete();
        return back()->with('success', __('Role deleted successfully'));
    }

}
