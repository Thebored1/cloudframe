<?php

namespace App\Http\Controllers\admin;

use App\Models\Role;
use App\Models\User;
use App\Models\Permission;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{
    public function create()
    {
        // Authorization
        if(!Auth::user()->isAuthorized('create-role')){
            abort(403, 'Permission denied.');
        }
        $permissions = Permission::get();
        return view('admin.roles.create', compact('permissions'));
    }

    public function save(Request $request)
    {
        // Authorization
        if(!Auth::user()->isAuthorized(['create-role', 'update-role'])){
            abort(403, 'Permission denied.');
        }

        $validator = Validator::make($request->all(), [
            'rolename' => 'required|max:255|unique:roles,name,'.$request->id.',id',
            //'permissions' => 'required|array|min:1'
        ]);
 
        if ($validator->fails()) {
            return redirect()->route('admin.role.create')->withInput()->withErrors($validator);
        }

        try {

            $is_admin = 0;
            if(isset($request->is_admin) && $request->is_admin == 1){
                $is_admin = 1;
                $permissions = Permission::pluck('id')->toArray();
            }else{
                if(isset($request->permissions) && count($request->permissions) > 0){
                    $permissions = $request->permissions;
                }else{
                    return redirect()->back()->withInput()->with('error', 'Atlease one permission must be checked before submit.');
                }
            }

            if($request->id){
                $role = Role::find($request->id);
                $role->update(['name' => $request->rolename, 'slug' => Str::slug($request->rolename), 'is_admin' => $is_admin]);
                $role->permissions()->sync($permissions);

                $return = 'admin.role.list';
            }else{
                $role = Role::create(['name' => $request->rolename, 'slug' => Str::slug($request->rolename), 'is_admin' => $is_admin, 'created_by' => $request->user()->id]);
                $role->permissions()->sync($permissions);

                $return = 'admin.role.create';
            }
            
           
        } catch(\Exception $e){
            return redirect()->route($return)->withInput()->with('error', 'There is some error generated.' . $e->getMessage());
        }

        return redirect()->route($return)->with('success', 'Role saved successfully.');
    }

    public function list(){

        // Authorization
        if(!Auth::user()->isAuthorized(['create-role', 'update-role', 'delete-role'])){
            abort(403, 'Permission denied.');
        }

        // Filter Record based on Admin
        if(Auth::user()->isAdmin()){
            $roles = Role::orderBy('updated_at', 'DESC')->get();
        }else{
            $roles = Role::where('created_by', Auth::user()->id)->orderBy('updated_at', 'DESC')->get();
        }

        return view('admin.roles.list', compact('roles'));
    }

    public function update(String $id){

        // Authorization
        if(!Auth::user()->isAuthorized(['update-role'])){
            abort(403, 'Permission denied.');
        }
        if(!Auth::user()->isAdmin()){
            $role = Role::findOrFail($id);
            if($role->created_by != Auth::user()->id){
                abort(403, 'Permission denied.');
            }
        }

        $role = Role::with(['permissions'])->findOrFail($id);
        $permissions = Permission::get();
        return view('admin.roles.update', compact('role','permissions'));
    }

    public function delete(String $id){

        // Authorization
        if(!Auth::user()->isAuthorized(['delete-role'])){
            abort(403, 'Permission denied.');
        }
        if(!Auth::user()->isAdmin()){
            $role = Role::findOrFail($id);
            if($role->created_by != Auth::user()->id){
                abort(403, 'Permission denied.');
            }
        }

        try {
            $chkusr = User::where('role_id', $id)->count();
            if($chkusr > 0){
                return redirect()->route('admin.role.list')->with('error', 'Role cannot detele as already assigned to user');
            }
            $role = Role::find($id);
            $role->delete();

        } catch(\Exception $e){
            return redirect()->route('admin.role.list')->with('error', 'There is some error generated.' . $e->getMessage());
        }

        return redirect()->route('admin.role.list')->with('success', 'Role deleted successfully.');
    }
}
