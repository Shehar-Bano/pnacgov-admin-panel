<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserAccount;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function permissionAssignIndex()
    {
        // $users = UserAccount::with('roles', 'permissions')->get();
        $users = UserAccount::with('roles', 'permissions')
        ->whereHas('permissions')
        ->whereDoesntHave('roles', function ($query) {
            $query->where('name', 'superadmin');
        })
        ->get();

        $roles = Role::all();
        $permissions = Permission::all();

        return view('admin.permission.index', compact('users', 'roles', 'permissions'));
    }


    public function permissionAssign()
    {

        $permissions = Permission::all()->groupBy(function ($permission) {
            $parts = explode(' ', $permission->name);


            // List of keywords we use for typical CRUD permissions
            $crudKeywords = ['view', 'create', 'edit', 'delete', 'update'];

            // If the first word is a CRUD keyword, group by the module name
            if (in_array(strtolower($parts[0]), $crudKeywords)) {
                array_shift($parts); // remove CRUD action
                return ucfirst(implode(' ', $parts)); // e.g., "Application"
            }

            // If it's not a CRUD permission, group it under "Category"
            // return 'Tab';
             return ucfirst(end($parts));
        });



        // $users = UserAccount::with('roles', 'permissions')->get();
        $users = UserAccount::with('roles')
        ->whereDoesntHave('roles', function ($query) {
            $query->where('name', 'superadmin');
        })
        ->get();

        $roles = Role::whereNot('name', 'superadmin')->get();

        return view('admin.permission.create', compact('permissions', 'users', 'roles'));
    }

    public function permissionAssignUpdate(Request $request)
    {
        $user = UserAccount::findOrFail($request->user_id);
        // dd($request->roles);
        $user->syncPermissions($request->permissions ?? []);
        $user->syncRoles($request->roles ?? []);

        return to_route('permission.assign.index')->with('success', 'Assign Permissions updated successfully.');
    }



    // Permission Cruds
    public function permissionIndex()
    {
        $permissions = Permission::all();

        return view('admin.permission.permission_index', compact('permissions'));
    }

    public function permissionCreate(Request $request)
    {
        $permission = new Permission();
        $permission->name = $request->name;
        $permission->guard_name = 'web';
        $permission->save();

        return to_route('permission.index')->with('success', 'New Permission created successfully.');
    }


    public function permissionEdit($id)
    {
        $permission = Permission::find($id);

        return view('admin.permission.edit', compact('permission'));
    }

    public function permissionUpdate(Request $request, $id)
    {
        $permission = Permission::find($id);
        $permission->name = $request->name;
        // $permission->guard_name = 'web';
        $permission->update();

        return to_route('permission.index')->with('success', 'New Permission updated successfully.');
    }

    public function permissionDestroy(Request $request, $id)
    {
        $permission = Permission::find($id);
        $permission->delete();

        return to_route('permission.index')->with('success', 'New Permission deleted successfully.');
    }


    public function getPermissions($id)
    {
        // dd($id);
        $user = UserAccount::with('roles', 'permissions')->find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json([
            'permissions' => $user->permissions->pluck('name'),
            'roles' => $user->roles->pluck('name')
        ]);
    }




    public function destroy($id)
    {
        $user = UserAccount::findOrFail($id);

        // Remove assigned roles first
        $user->roles()->detach(); // If you're using Spatie

        // Delete the user
        $user->delete();

        return redirect()->route('permission.index')->with('success', 'User deleted successfully.');
    }



    public function update(Request $request, User $user)
    {
        $user->syncRoles($request->roles ?? []);
        $user->syncPermissions($request->permissions ?? []);

        return redirect()->back()->with('success', 'User roles and permissions updated.');
    }
}
