<?php

namespace App\Http\Controllers\admin;


use App\Models\Tag;
use App\Models\Post;
use App\Models\PostTag;
use App\Models\Category;
use App\Models\User;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Drivers\Gd\Driver;

class PostController extends Controller
{
    public function create()
    {
        // Authorization
        if(!Auth::user()->isAuthorized('create-post')){
            abort(403, 'Permission denied.');
        }
        $tags = Tag::get();
        $categories = $this->category_array(Category::with(['children_recursive'])->whereNull('parent_category_id')->get());
        return view('admin.posts.create', compact('tags','categories'));
    }

    public function save(Request $request)
    {
        // Authorization
        if(!Auth::user()->isAuthorized(['create-post', 'update-post'])){
            abort(403, 'Permission denied.');
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|max:255|unique:posts,title,'.$request->id.',id',
            'slug' => 'required|max:255|unique:posts,slug,'.$request->id.',id',
            'body' => 'required',
            'create_datetime' => 'required',
            // 'image' => 'nullable|sometimes|image|mimes:jpeg,png',
            'pdf' => 'nullable|sometimes|mimes:pdf',
        ]);
        
        if ($validator->fails()) {
            return redirect()->route('admin.post.create')->withInput()->withErrors($validator);
        }

        try {
            $create_datetime_arr = explode("T", $request->create_datetime);
            $create_datetime_ts = $create_datetime_arr[0].' '.$create_datetime_arr[1].':00';
            $image = $this->uploadImage($request);
            $pdf = $this->uploadPdf($request);
            $record = [
                'title' => $request->title,
                'slug' => $request->slug,
                'body' => $request->body,
                'body_text' => $request->body_text ? $request->body_text : trim(preg_replace('/\s\s+/', ' ', strip_tags($request->body))),
                'create_datetime' => $create_datetime_ts,
                'description' => $request->description,
                'meta_keywords' => $request->meta_keywords,
                'meta_description' => $request->meta_description,
                'status' => $request->action ? $request->action : 0 ,
                'is_press_release' => $request->is_press_release ? 1 : 0,
            ];
            
            if(isset($request->image)){
                $record['image'] = $image;
            }

            if(isset($request->pdf)){
                $record['pdf'] = $pdf;
            }

            if($request->id){
                $record['created_by'] = $request->created_by;
                $post = Post::find($request->id);
                $post->update($record);
            }else{
                $record['created_by'] = $request->user()->id;
                $post = Post::create($record);
            }

                PostTag::where('post_id', $post->id)->delete();
                if(isset($request->tags)){
                    if(count($request->tags) > 0){
                        foreach($request->tags as $tag){
                            $newptag = new PostTag;
                            $newptag->post_id = $post->id;
                            $newptag->tag_id = $tag;
                            $newptag->save();
                        }
                    }
                }
                

                PostCategory::where('post_id', $post->id)->delete();
                if(isset($request->categories)){
                    if(count($request->categories) > 0){
                        foreach($request->categories as $category){
                            $newpcategory = new PostCategory;
                            $newpcategory->post_id = $post->id;
                            $newpcategory->category_id = $category;
                            $newpcategory->save();
                        }
                    }
                }


        } catch(\Exception $e){
            return redirect()->route('admin.post.list')->withInput()->with('error', 'There is some error generated.' . $e->getMessage());
        }
        return redirect()->route('admin.post.list')->with('success', 'Post saved successfully.');
    }

    public function list(){
        // Authorization
        if(!Auth::user()->isAuthorized(['create-post', 'update-post', 'delete-post'])){
            abort(403, 'Permission denied.');
        }

        // Filter Record based on Admin
        if(Auth::user()->isAdmin()){
            $posts = Post::with(['tags', 'categories'])->orderBy('status', 'ASC')->orderBy('create_datetime', 'DESC')->get();
        }else{
            $posts = Post::where('created_by', Auth::user()->id)->with(['tags', 'categories'])->orderBy('create_datetime', 'DESC')->get();
        }
        //dd($posts);
        
        return view('admin.posts.list', compact('posts'));
    }

    public function update(String $id){

        // Authorization
        if(!Auth::user()->isAuthorized(['update-post'])){
            abort(403, 'Permission denied.');
        }
        if(!Auth::user()->isAdmin()){
            $post = Post::findOrFail($id);
            if($post->created_by != Auth::user()->id){
                abort(403, 'Permission denied.');
            }
        }
        
		$users = User::get();
        $tags = Tag::get();
        $categories = $this->category_array(Category::with(['children_recursive'])->whereNull('parent_category_id')->get());
        $post = Post::findOrFail($id);
        return view('admin.posts.update', compact('tags','categories','post','users'));
    }

    public function uploadImage($request){
        if($request->has('image')){
            $image = $request->file('image');
            $filename = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $manager = new ImageManager(new Driver());
            // dd(file_get_contents($image));
            $img = $manager->read(file_get_contents($image));
            $img->scale(width: 600);
            /*  ==========
                Date: 22 Feb, 2025
                Ref: Fix incorrect path issue while uploading image
                Changes: Change public path function
                Og: $img->toPng()->save(base_path('public/admin_build/upload/post/'.$filename));
            */
            $img->toPng()->save(base_path('../public_html/admin_build/upload/post/'.$filename));
            return $filename;
        }
        return null;
    }

    public function uploadPdf($request){

        if($request->has('pdf')){
            $file = $request->file('pdf');
            $filename = hexdec(uniqid()).'.'.$file->getClientOriginalExtension();
            /*  ==========
                Date: 22 Feb, 2025
                Ref: Fix incorrect path issue while uploading pdf
                Changes: Change public path function
                Og:  $file->move(public_path('admin_build/upload/post/pdf'), $filename);
            */
            $file->move(base_path('../public_html/admin_build/upload/post/pdf'), $filename);
            return $filename;
        }
        return null;
    }

    public function category_array($categories)
    {
        $arr = [];
        $margin = 0;
        foreach($categories as $category){
            
            $newarr = ['id' => $category->id, 'name' => $category->name, 'margin' => $margin];
            array_push($arr, $newarr);
            $this->recursive_category($category->children_recursive, $arr, $margin);
        }
        return $arr;
    }

    public function recursive_category($categories, &$arr, $margin){
        $margin = $margin + 15;
        foreach($categories as $category){
            $newarr = ['id' => $category->id, 'name' => $category->name, 'margin' => $margin];
            array_push($arr, $newarr);
            $this->recursive_category($category->children_recursive, $arr, $margin);
        }
    }

    public function ckeditorupload(Request $request){
        //dd($request);
        if($request->hasFile('files')){
            $orgname=$request->file('files')[0]->getClientOriginalName();
            $filename=pathinfo($orgname,PATHINFO_FILENAME);
            $extention=$request->file('files')[0]->getClientOriginalExtension();
            $filename=$filename.'-'.time().'.'.$extention;
            $request->file('files')[0]->move(public_path('admin_build/media'),$filename);
            $url=asset('admin_build/media/'.$filename);
            return response()->json(
                array(
                    'success' => true,
                    'time' => '2024-09-13 08:58:40',
                    'data' =>
                    array(
                        'baseurl' => url('/').'/admin_build/media/',
                        'messages' =>
                        array(
                            0 => 'File '.$filename.' was uploaded',
                        ),
                        'files' =>
                        array(
                            0 => $filename,
                        ),
                        'isImages' =>
                        array(
                            0 => true,
                        ),
                        'code' => 220,
                    ),
                    'elapsedTime' => 0,
                )
            );
        }

    }

    public function delete(String $id){

        // Authorization
        if(!Auth::user()->isAuthorized(['delete-post'])){
            abort(403, 'Permission denied.');
        }
        if(!Auth::user()->isAdmin()){
            $post = Post::findOrFail($id);
            if($post->created_by != Auth::user()->id){
                abort(403, 'Permission denied.');
            }
        }

        try {
            $post = Post::find($id);
            PostTag::where('post_id', $post->id)->delete();
            PostCategory::where('post_id', $post->id)->delete();
            $post->delete();
            
        } catch(\Exception $e){
            return redirect()->route('admin.post.list')->with('error', 'There is some error generated.' . $e->getMessage());
        }

        return redirect()->route('admin.post.list')->with('success', 'Post deleted successfully.');
    }
}
