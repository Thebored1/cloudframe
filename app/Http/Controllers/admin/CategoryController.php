<?php

namespace App\Http\Controllers\admin;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\PostCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class CategoryController extends Controller
{
	
	
    public function create()
    {
        // Authorization
        if(!Auth::user()->isAuthorized('create-category')){
            abort(403, 'Permission denied.');
        }
        $categories = Category::get();
        return view('admin.categories.create', compact('categories'));
    }

    public function save(Request $request)
    {
		
		// Authorization
        if(!Auth::user()->isAuthorized(['create-category', 'update-category'])){
            abort(403, 'Permission denied.');
        }
		
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255|unique:categories,name,'.$request->id.',id',
            'slug' => 'required',
            'parent_category_id' => 'nullable|numeric',
            'image' => 'nullable|sometimes|image|mimes:jpeg,png',
        ]);
 
        if ($validator->fails()) {
            return redirect()->route('admin.category.create')->withInput()->withErrors($validator);
        }

        try {
            
            $image = $this->uploadImage($request);
            $record = [
                'name' => $request->name,
                'slug' => $request->slug,
                'parent_category_id' => $request->parent_category,
                'description' => $request->description,
            ];

            if(isset($request->image)){
                $record['image'] = $image;
            }
            
                if($request->id){
                   $category = Category::find($request->id);
                   $category->update($record);
                }else{
                   $record['created_by'] = $request->user()->id;
                   $category = Category::create($record);
                }
        } catch(\Exception $e){
            return redirect()->route('admin.category.list')->withInput()->with('error', 'There is some error generated.' . $e->getMessage());
        }
        return redirect()->route('admin.category.list')->with('success', 'Category saved successfully.');
    }

    public function list(){

        // Authorization
        if(!Auth::user()->isAuthorized(['create-category', 'update-category', 'delete-category'])){
            abort(403, 'Permission denied.');
        }

        // Filter Record based on Admin
        if(Auth::user()->isAdmin()){
            $categories = Category::orderBy('updated_at', 'DESC')->get();
        }else{
            $categories = Category::where('created_by', Auth::user()->id)->orderBy('updated_at', 'DESC')->get();
        }
        
        return view('admin.categories.list', compact('categories'));
    }

    public function update(String $id)
    {
        // Authorization
        if(!Auth::user()->isAuthorized(['update-category'])){
            abort(403, 'Permission denied.');
        }
        if(!Auth::user()->isAdmin()){
            $category = Category::find($id);
            if($category->created_by != Auth::user()->id){
                abort(403, 'Permission denied.');
            }
        }

        $categories = Category::get();
        $category = Category::find($id);
        return view('admin.categories.update', compact('category','categories'));
    }

    public function uploadImage($request){

        if($request->has('image')){
            $image = $request->file('image');
            
            $filename = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $manager = new ImageManager(new Driver());
            
            $img = $manager->read(file_get_contents($image));
            $img->scale(width: 300);
            $img->toPng()->save(base_path('public/admin_build/upload/category/'.$filename));
            return $filename;
        }
        return null;
    }

    public function delete(String $id){

        // Authorization
        if(!Auth::user()->isAuthorized(['delete-category'])){
            abort(403, 'Permission denied.');
        }
        if(!Auth::user()->isAdmin()){
            $category = Category::find($id);
            if($category->created_by != Auth::user()->id){
                abort(403, 'Permission denied.');
            }
        }

        try {
            $chkcategory = PostCategory::where('category_id', $id);
            if($chkcategory->count() > 0){
                $chkcategory->delete();
                //return redirect()->route('admin.category.list')->with('error', 'Category cannot detele as already used in Post');
            }
            $category = Category::find($id);
            $category->delete();
            
        } catch(\Exception $e){
            return redirect()->route('admin.category.list')->with('error', 'There is some error generated.' . $e->getMessage());
        }

        return redirect()->route('admin.category.list')->with('success', 'Category deleted successfully.');
    }
}
