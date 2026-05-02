<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Models\Permission;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\File;

class TestController extends Controller
{
    public function test()
    {
		$html= File::get('code_navigator/build/index.html');
        return view('test', compact('html'));

        $permissionarr = [
				'Create post',
				'Update post',
				'Delete post',
				'View post',
				'Create user',
				'Update user',
				'Delete user', 
				'View user',
				'Create role',
				'Update role',
				'Delete role', 
				'View role',
				'Create category',
				'Update category',
				'Delete category', 
				'View category',
				'Create tag',
				'Update tag',
				'Delete tag', 
				'View tag',
			];
			
		$permissions = DB::table('permissions')->get();
		$i = 0;
		foreach($permissions as $permission){
			
			if(count($permissionarr) > $i){
				DB::table('permissions')->where('id', $permission->id)->update(['name' => $permissionarr[$i], 'slug' => Str::slug($permissionarr[$i])]);
			}
			$i++;
		}
    }
}
