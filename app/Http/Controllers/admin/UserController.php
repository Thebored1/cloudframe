<?php

namespace App\Http\Controllers\admin;

use App\Models\Tag;
use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Intervention\Image\Drivers\Gd\Driver;

class UserController extends Controller
{
    public function create()
    {
        // Authorization
        if(!Auth::user()->isAuthorized('create-user')){
            abort(403, 'Permission denied.');
        }
        $roles = Role::get();
        return view('admin.users.create', compact('roles'));
    }

    public function save(Request $request)
    {
        // Authorization
        if(!Auth::user()->isAuthorized(['create-user', 'update-user'])){
            abort(403, 'Permission denied.');
        }

        if($request->id)
        {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'email' => 'required|max:255|unique:users,email,'.$request->id.',id',
                'role' => 'required',
                'image' => 'nullable|sometimes|image|mimes:jpeg,png',
            ]);
        }
        else
        {

            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'email' => 'required|max:255|unique:users,email,'.$request->id.',id',
                'role' => 'required',
                'username' => 'required|max:255|unique:users,username,'.$request->id.',id',
                'password' =>  ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
                'image' => 'nullable|sometimes|image|mimes:jpeg,png',
            ]);

        }
 
        if ($validator->fails()) {
            return redirect()->route('admin.user.create')->withInput()->withErrors($validator);
        }
        $return = 'admin.user.list';
        try {
                if($request->id){

                    $user = User::find($request->id);
                    $user->name = $request->name;
                    $user->email = $request->email;
                    $user->designation = $request->designation;
                    $user->about = $request->about;
                    $user->role_id = $request->role;
                    $user->save();
    
                   // $permissions = DB::table('roles_permissions')->where('role_id', $request->role)->pluck('permission_id')->toArray();
                   // $user->permissions()->sync($permissions);

                    

                }else{
                    $user = new User;
                    $user->name = $request->name;
                    $user->username = $request->username;
                    $user->email = $request->email;
                    $user->designation = $request->designation;
                    $user->about = $request->about;
                    $user->role_id = $request->role;
                    $user->password = Hash::make($request->password);
                    $user->created_by = $request->user()->id;
                    $user->save();

                   // $permissions = DB::table('roles_permissions')->where('role_id', $request->role)->pluck('permission_id')->toArray();
                   // $user->permissions()->attach($permissions);

                    $return = 'admin.user.create';
                }

                if(isset($request->image)){
                    $image = $this->uploadImage($request);
                    $usrimg = User::find($user->id);
                    $usrimg->image = $image;
                    $usrimg->save();
                }
           
        } catch(\Exception $e){
            return redirect()->route($return)->withInput()->with('error', 'There is some error generated.' . $e->getMessage());
        }
        return redirect()->route($return)->with('success', 'User saved successfully.');
    }

    public function list(){

         // Authorization
        if(!Auth::user()->isAuthorized(['create-user', 'update-user', 'delete-user'])){
            abort(403, 'Permission denied.');
        }

        // Filter Record based on Admin
        if(Auth::user()->isAdmin()){
            $users = User::orderBy('updated_at', 'DESC')->get();
        }else{
            $users = User::where('created_by', Auth::user()->id)->orderBy('updated_at', 'DESC')->get();
        }
        
        return view('admin.users.list', compact('users'));
    }

    public function update(String $id)
    {
        // Authorization
        if(!Auth::user()->isAuthorized(['update-user'])){
            abort(403, 'Permission denied.');
        }
        if(!Auth::user()->isAdmin()){
            $user = User::findOrFail($id);
            if($user->created_by != Auth::user()->id){
                abort(403, 'Permission denied.');
            }
        }

        $roles = Role::get();
        $user = User::findOrFail($id);
        return view('admin.users.update', compact('roles','user'));
    }

    public function uploadImage($request){

        if($request->has('image')){
            $image = $request->file('image');
            $filename = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $manager = new ImageManager(new Driver());
            
            $img = $manager->read(file_get_contents($image));
            $img->scale(width: 200);
            $img->toPng()->save(base_path('public/admin_build/upload/user/'.$filename));
            return $filename;
        }
        return null;
    }

    public function destroy(String $id)
    {
        // Authorization
        if(!Auth::user()->isAuthorized(['delete-user'])){
            abort(403, 'Permission denied.');
        }
        if(!Auth::user()->isAdmin()){
            $user = User::findOrFail($id);
            if($user->created_by != Auth::user()->id){
                abort(403, 'Permission denied.');
            }
        }

        $user = User::findOrFail($id);
        $users = User::where('id', '!=', $id)->get();
        return view('admin.users.delete', compact('users','user'));

    }

    public function destroysubmit(Request $request)
    {
        // Authorization
        if(!Auth::user()->isAuthorized(['delete-user'])){
            abort(403, 'Permission denied.');
        }
        if(!Auth::user()->isAdmin()){
            $user = User::findOrFail($request->id);
            if($user->created_by != Auth::user()->id){
                abort(403, 'Permission denied.');
            }
        }

        $validator = Validator::make($request->all(), [
            'user' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        try{

            $user = User::findOrFail($request->id);

            if(Post::where('created_by', $request->id)->count() > 0){
                Post::where('created_by', $request->id)->update(['created_by', $request->user]);
            }

            if(Tag::where('created_by', $request->id)->count() > 0){
                Tag::where('created_by', $request->id)->update(['created_by', $request->user]);
            }

            if(User::where('created_by', $request->id)->count() > 0){
                User::where('created_by', $request->id)->update(['created_by', $request->user]);
            }

            if(Role::where('created_by', $request->id)->count() > 0){
                Role::where('created_by', $request->id)->update(['created_by', $request->user]);
            }

            $user->delete();

            
        } catch(\Exception $e){
            return redirect()->route('admin.user.list')->with('error', 'There is some error generated.' . $e->getMessage());
        }
        return redirect()->route('admin.user.list')->with('success', 'User deleted successfully.');
    }
}
