<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\Role;
use App\Models\User;
use App\Models\UserAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view user'])->only(['adminUserIndex']);
        $this->middleware(['permission:create user'])->only(['adminUserCreate']);
        $this->middleware(['permission:edit user'])->only(['adminUserEdit']);
        $this->middleware('permission:delete user')->only(['adminUserDestroy']);
        $this->middleware('permission:view cab user')->only(['userIndex', 'userShow']);
    }


    public function adminUserIndex()
    {
        $users = UserAccount::all();
        return view('admin.user.index', compact('users'));
    }

    public function adminUserCreate(){

        $roles = Role::all();
        return view('admin.user.create', compact('roles'));
    }

    public function adminUserStore(UserRequest $request){

        $user = new UserAccount();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role_id = $request->role_id;
        $user->syncRoles($request->role_id ?? []);
        $user->department = $request->department;
        $user->password = Hash::make($request->password);
        $user->save();

        return to_route('admin.user.index')->with('success', 'User created successfully');
    }
    public function adminUserEdit($id){

        $user = UserAccount::find($id);
        $roles = Role::all();

        return view('admin.user.edit', compact('user', 'roles'));
    }

    public function adminUserShow($id){

        $users = User::with('userDetail')->where('id', $id)->first();
        // dd($users->userDetail[0]->dob);
        return view('admin.user.show', compact('users'));
    }

    public function adminUserUpdate(UserRequest $request, $id){

        $user = UserAccount::find($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role_id = $request->role_id;
        $user->syncRoles($request->role_id ?? []);
        $user->department = $request->department;
        $user->password = Hash::make($request->password);
        $user->update();

        return to_route('admin.user.index')->with('success', 'User updated successfully');
    }
    public function adminUserDestroy($id){

        $user = UserAccount::find($id);
        $user->delete();

        return to_route('admin.user.index')->with('success', 'User deleted successfully');
    }



    // Normal User

    public function userIndex()
    {
        $users = User::whereNot('user_role', 'admin')->get();
        return view('admin.user_panel.index', compact('users'));
    }

    public function userShow($id){
        // dd('ok');
        $user = User::with('userDetail')->where('id', $id)->first();
        // dd($user->userDetail->dob);

        // $user = User::with('userDetail')
        //     ->whereHas('userDetail', function ($query) use ($id) {
        //     $query->where('user_id', $id);
        // })
        // ->first();
        // dd($user);
        return view('admin.user_panel.show', compact('user'));
    }
}
