<?php

namespace App\Http\Controllers\admin;

use App\Models\Tag;
use App\Models\PostTag;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class TagController extends Controller
{
    public function create()
    {
        // Authorization
        if(!Auth::user()->isAuthorized('create-tag')){
            abort(403, 'Permission denied.');
        }
        return view('admin.tags.create');
    }

    public function save(Request $request)
    {
        // Authorization
        if(!Auth::user()->isAuthorized(['create-tag', 'update-tag'])){
            abort(403, 'Permission denied.');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255|unique:tags,name,'.$request->id.',id',
            'slug' => 'required'
        ]);
 
        if ($validator->fails()) {
            return redirect()->route('admin.tag.create')->withInput()->withErrors($validator);
        }

        try {
                $record = [
                    'name' => $request->name,
                    'slug' => $request->slug,
                    'description' => $request->description,
                ];

                if($request->id){
                   $tag = Tag::find($request->id);
                   $tag->update($record);
                }else{
                   $record['created_by'] = $request->user()->id;
                   $tag = Tag::create($record);
                }
        } catch(\Exception $e){
            return redirect()->route('admin.tag.list')->withInput()->with('error', 'There is some error generated.' . $e->getMessage());
        }
        return redirect()->route('admin.tag.list')->with('success', 'Tag saved successfully.');
    }

    public function list(){

         // Authorization
         if(!Auth::user()->isAuthorized(['create-tag', 'update-tag', 'delete-tag'])){
            abort(403, 'Permission denied.');
        }

        // Filter Record based on Admin
        if(Auth::user()->isAdmin()){
            $tags = Tag::orderBy('updated_at', 'DESC')->get();
        }else{
            $categories = Tag::where('created_by', Auth::user()->id)->orderBy('updated_at', 'DESC')->get();
        }

        
        return view('admin.tags.list', compact('tags'));
    }

    public function update(String $id){

        // Authorization
        if(!Auth::user()->isAuthorized(['update-tag'])){
            abort(403, 'Permission denied.');
        }

        if(!Auth::user()->isAdmin()){
            $tag = Tag::find($id);
            if($tag->created_by != Auth::user()->id){
                abort(403, 'Permission denied.');
            }
        }

        $tag = Tag::find($id);
        return view('admin.tags.update', compact('tag'));
    }

    public function delete(String $id){

        // Authorization
        if(!Auth::user()->isAuthorized(['delete-tag'])){
            abort(403, 'Permission denied.');
        }
        if(!Auth::user()->isAdmin()){
            $tag = Tag::find($id);
            if($tag->created_by != Auth::user()->id){
                abort(403, 'Permission denied.');
            }
        }

        try {
            $chkpost = PostTag::where('tag_id', $id)->count();
            if($chkpost > 0){
                $chkpost->delete();
                //return redirect()->route('admin.tag.list')->with('error', 'Tag cannot detele as already used in post');
            }
            $tag = Tag::find($id);
            $tag->delete();
            
        } catch(\Exception $e){
            return redirect()->route('admin.tag.list')->with('error', 'There is some error generated.' . $e->getMessage());
        }

        return redirect()->route('admin.tag.list')->with('success', 'Tag deleted successfully.');
    }
}
