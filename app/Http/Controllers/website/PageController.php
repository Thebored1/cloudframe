<?php

namespace App\Http\Controllers\website;

use App\Models\Tag;
use App\Models\Post;
use App\Models\PostTag;
use App\Mail\TestMail;
use App\Mail\AtlasEnquiryMail;
use Mail;
use App\Models\Category;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PageCategory;
use App\Models\Video;
use Illuminate\Support\Facades\File;

class PageController extends Controller
{
    public function home(){
        // Home page id is 1
        $home_categories = PageCategory::where('page_id', 1)->pluck('category_id')->toArray();
        $searchedcategory_ids = $this->category_array(Category::with(['children_recursive'])->whereIn('id', $home_categories)->get());
        $post_ids = PostCategory::whereIn('category_id', $searchedcategory_ids)->pluck('post_id')->toArray();
        $posts = Post::where('status', 1)->whereIn('id', $post_ids)->orderBy('create_datetime', 'DESC')->limit(3)->get();
        $category_name = null;
        $category = Category::whereIn('id', $searchedcategory_ids)->first();
        if($category){
            $category_name = $category->name;
        }

        //dd($posts);
        return view('website.home', compact('posts','category_name'));
    }

    // public function homeRedesign(){
    //     // Home page id is 1
    //     $home_categories = PageCategory::where('page_id', 1)->pluck('category_id')->toArray();
    //     $searchedcategory_ids = $this->category_array(Category::with(['children_recursive'])->whereIn('id', $home_categories)->get());
    //     $post_ids = PostCategory::whereIn('category_id', $searchedcategory_ids)->pluck('post_id')->toArray();
    //     $posts = Post::where('status', 1)->whereIn('id', $post_ids)->orderBy('create_datetime', 'DESC')->limit(3)->get();
    //     $category_name = null;
    //     $category = Category::whereIn('id', $searchedcategory_ids)->first();
    //     if($category){
    //         $category_name = $category->name;
    //     }

    //     //dd($posts);
    //     return view('website.home_redesign', compact('posts','category_name'));
    // }

    public function customers(){
        $posts = $this->posts(2)->paginate(9);
        return view('website.customers', compact('posts'));
    }

    public function partners(){
        return view('website.partners');
    }

    public function singlePartner(string $slug){
        switch($slug){
            case "microsoft":
                $posts = $this->posts(3)->get();
                return view('website.partners_microsoft', compact('posts'));
                break;
            case "epam":
                $posts = $this->posts(4)->get();
                return view('website.partners_epam', compact('posts'));
                break;
            case "gft":
                $posts = $this->posts(5)->get();
                return view('website.partners_gft', compact('posts'));
                break;
            default:
                return view('website.partners');
        }
    }

    public function resources(Request $request)
    {
        // Resource page id is 6
        $resource_categories = PageCategory::where('page_id', 6)->pluck('category_id')->toArray();
        $categories = Category::select('name')->whereIn('id', $resource_categories)->whereNull('parent_category_id')->get();

        if($request->category){
            
            $posts = [];

            $searched_category = Category::where('name', $request->category)->first();
            if(!is_null($searched_category)){
               
                if(in_array($searched_category->id, $resource_categories)){

                    // Get all categories including child.
                    $searchedcategory_ids = $this->category_array(Category::with(['children_recursive'])->where('name', $request->category)->get());

                    $post_ids = PostCategory::whereIn('category_id', $searchedcategory_ids)->pluck('post_id')->toArray();
                    $posts = Post::where('status', 1)->orderBy('create_datetime', 'DESC')->whereIn('id', $post_ids)->paginate(21)->withQueryString();

                }
            }
            
            

        }else{

            $searchedcategory_ids = $this->category_array(Category::with(['children_recursive'])->whereIn('id', $resource_categories)->get());
            $post_ids = PostCategory::whereIn('category_id', $searchedcategory_ids)->pluck('post_id')->toArray();
            $posts = Post::where('status', 1)->whereIn('id', $post_ids)->orderBy('create_datetime', 'DESC')->paginate(21)->withQueryString();
        }
        
        return view('website.resources', compact('categories', 'posts'));
    }

    public function resource(String $slug){

       
        $post = Post::with(['tags','categories','created_by_user'])->where('status', 1)->where('slug', $slug)->first();
        if(is_null($post)){
            abort(404);
        }
        $pre_post = Post::where('create_datetime', '<', $post->create_datetime)->where('status', 1)->orderBy('create_datetime', 'DESC')->first();
        $next_post = Post::where('create_datetime', '>', $post->create_datetime)->where('status', 1)->orderBy('create_datetime', 'ASC')->first();
        $recent_posts = Post::orderBy('create_datetime', 'DESC')->limit(6)->get();
        $popular_tags = Tag::get();
        
        $tag_ids = $post->tags->pluck('tag_id')->toArray();
        $category_ids = $post->categories->pluck('category_id')->toArray();
        $resource_categories = PageCategory::where('page_id', 6)->pluck('category_id')->toArray();
        $categories = Category::whereIn('id', $resource_categories)->get();
        $post_categories = Category::whereIn('id', $category_ids)->get();
        $tags = Tag::whereIn('id', $tag_ids)->get();

       // dd($category_ids);

        $tags_related_post_ids = PostTag::whereIn('tag_id', $tag_ids)->pluck('post_id')->toArray();
        $tags_related_posts = Post::whereIn('id', $tags_related_post_ids)->get();

        $category_related_post_ids = PostCategory::whereIn('category_id', $category_ids)->pluck('post_id')->toArray();
        $category_related_posts = Post::whereIn('id', $category_related_post_ids)->get();
		
		$related_post_ids = array_unique(array_merge ($tags_related_post_ids, $category_related_post_ids));
		$related_posts = Post::whereIn('id', $related_post_ids)->where('slug','!=', $slug)->limit(4)->get();

       // dd($post, $recent_posts, $popular_tags, $tags_related_posts, $category_related_posts);

        return view('website.single_post', compact('post', 'tags', 'recent_posts', 'popular_tags', 'tags_related_posts', 'category_related_posts', 'related_posts', 'categories', 'post_categories', 'pre_post', 'next_post'));
    }

    // public function openPositions(){
    //     return view('website.open_positions');
    // }

    // public function download(){
    //     return view('website.download');
    // }

    public function team(){
        return view('website.team');
    }

    public function contactus(){
        return view('website.contact');
    }
    
    public function privacypolicy(){
        return view('website.privacy_policies');
    }

    public function contactus_email(Request $request){
        //dd($request);
        $secretKey = "6LcaHBobAAAAALAGMlnsVGgz-yfSNz8Mz4fbzExc";
        $captcha = $request->g_recaptcha_response;
        $remoteip= $request->ip();
		if (!$captcha) {
            return redirect()->back()->with('error', 'Please check the the captcha form.');
		}

		// post request to server
		$url = 'https://www.google.com/recaptcha/api/siteverify';
		$data = array('secret' => $secretKey, 'response' => $captcha, 'remoteip'=> $remoteip);

		$options = array(
			'http' => array(
				'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
				'method'  => 'POST',
				'content' => http_build_query($data)
			)
		);
		$context  = stream_context_create($options);
		$res = file_get_contents($url, false, $context);
		$resArr = json_decode($res, true);
        if(!isset($resArr['success']) || $resArr['success']!=1){
            return redirect()->back()->with('error', 'Captcha verification failed!');
        }
        if($resArr['score'] < 0.5){
            return redirect()->back()->with('error', 'Captcha verification failed!');
        }
        // if($resArr['hostname'] != "CloudFrame.com"){
        //     return redirect()->back()->with('error', 'Captcha verification failed!');
        // }
    
        try {
            // Receiver Email: mac.boyle@CloudFrame.com
            /*  ==========
                Date: 01 Sep, 2025
                Ref: Elango
                Changes: Change to address and add cc
                Og: Mail::to('mac.boyle@CloudFrame.com')->send(new TestMail($request->all()));
            */
            Mail::to('jonathan.morris@CloudFrame.com')->cc(['vibha.balaji@CloudFrame.com', 'michael.edelson@CloudFrame.com'])->send(new TestMail($request->all()));
        } catch(\Exception $e){
            return redirect()->back()->with('error', 'There is some error generated.'.$e->getMessage());
        }

        // return redirect()->back()->with('success', 'We get your request. We contact you shortly. Thanks');
        return redirect()->route('thankyou');

    }

    public function codeNavigator(){
        return view('website.code_navigator');
    }

    // public function codeNavigatorApp(){
    //     $html= File::get('code_navigator/build/index.html');
    //     return view('website.code_navigator_app', compact('html'));
    // }

    public function codenavigatorDetail(){
        return view('website.codenavigator_detail');
    }

    public function atlas(){
        return view('website.atlas');
    }

    /*  ==========
        Date: 13 Sep, 2025
        Ref: Vibha, Michael
        Changes: Create a function for atlas contact page
    */
    public function atlasContact(){
        return view('website.atlas_contact');
    }

    /*  ==========
        Date: 13 Sep, 2025
        Ref: Vibha, Michael
        Changes: Create a function for sending email from atlas contact page
    */
    public function atlasContactEmail(Request $request){
        //dd($request);
        $secretKey = "6LcaHBobAAAAALAGMlnsVGgz-yfSNz8Mz4fbzExc";
        $captcha = $request->g_recaptcha_response;
        $remoteip= $request->ip();
		if (!$captcha) {
            return redirect()->back()->with('error', 'Please check the the captcha form.');
		}

		// post request to server
		$url = 'https://www.google.com/recaptcha/api/siteverify';
		$data = array('secret' => $secretKey, 'response' => $captcha, 'remoteip'=> $remoteip);

		$options = array(
			'http' => array(
				'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
				'method'  => 'POST',
				'content' => http_build_query($data)
			)
		);
		$context  = stream_context_create($options);
		$res = file_get_contents($url, false, $context);
		$resArr = json_decode($res, true);
        if(!isset($resArr['success']) || $resArr['success']!=1){
            return redirect()->back()->with('error', 'Captcha verification failed!');
        }
        if($resArr['score'] < 0.5){
            return redirect()->back()->with('error', 'Captcha verification failed!');
        }
        // if($resArr['hostname'] != "CloudFrame.com"){
        //     return redirect()->back()->with('error', 'Captcha verification failed!');
        // }
    
        try {
            // Receiver Email: mac.boyle@CloudFrame.com
            /*  ==========
                Date: 01 Sep, 2025
                Ref: Elango
                Changes: Change to address and add cc
                Og: Mail::to('mac.boyle@CloudFrame.com')->send(new TestMail($request->all()));
            */
            // Mail::to('vdruwanshi@gmail.com')->send(new AtlasEnquiryMail($request->all()));
            Mail::to('jonathan.morris@CloudFrame.com')->cc(['vibha.balaji@CloudFrame.com', 'michael.edelson@CloudFrame.com'])->send(new AtlasEnquiryMail($request->all()));
        } catch(\Exception $e){
            return redirect()->back()->with('error', 'There is some error generated.'.$e->getMessage());
        }

        // return redirect()->back()->with('success', 'We get your request. We contact you shortly. Thanks');
        return redirect()->route('atlasThankyou');
    }

    /*  ==========
        Date: 18 Sep, 2025
        Ref: Vibha, Michael
        Changes: Thank you page for atlas
    */
    public function atlasThankyou(){
        return view('website.atlas_thankyou');
    }

    public function proServices(){
        return view('website.pro_services');
    }

    public function about(){
        return view('website.about');
    }

    public function cost(){
        return view('website.cost');
    }

    public function continuity(){
        return view('website.continuity');
    }

    public function innovation(){
        return view('website.innovation');
    }

    public function product(){
        return view('website.product');
    }

    public function help(){
        return view('website.help');
    }

    public function isgAwards(){
        return view('website.isg_awards');
    }
    
    public function thankyou(){
        return view('website.thankyou');
    }

    public function videos(){
        // $arr = [
        //     "https://www.youtube.com/embed/qh7W38xYVuk",
        //     "https://www.youtube.com/embed/vCnpbijsuME",
        //     "https://www.youtube.com/embed/c_6PcMn1hmE",
        //     "https://www.youtube.com/embed/njpccM60jP4",
        //     "https://www.youtube.com/embed/P3OwkrQ7kkU",
        //     "https://www.youtube.com/embed/lA1IxKuUDpQ",
        //     "https://www.youtube.com/embed/qYv4UpVNfg0",
        //     "https://www.youtube.com/embed/o9L-slbObZ0",
        //     "https://www.youtube.com/embed/Ge0VtkapVcc",
        //     "https://www.youtube.com/embed/hx6JYVHBGRw"
        // ];
        // foreach($arr as $url){
        //     $video= new Video;
        //     $video->url= $url;
        //     $video->save();
        // }
        $videos= Video::all();
        return view('website.videos', compact('videos'));
    }
    
    protected function category_array($categories)
    {
        $arr = [];
        foreach($categories as $category){
            array_push($arr, $category->id);
            $this->recursive_category($category->children_recursive, $arr);
        }
        return $arr;
    }

    protected function recursive_category($categories, &$arr){
        foreach($categories as $category){
            array_push($arr, $category->id);
            $this->recursive_category($category->children_recursive, $arr);
        }
    }

    protected function posts($page){
        // $page will hole id of page from pages table
        $thispage_categories = PageCategory::where('page_id', $page)->pluck('category_id')->toArray();
        $searchedcategory_ids = $this->category_array(Category::with(['children_recursive'])->whereIn('id', $thispage_categories)->get());
        $post_ids = PostCategory::whereIn('category_id', $searchedcategory_ids)->pluck('post_id')->toArray();
        $posts = Post::where('status', 1)->whereIn('id', $post_ids)->orderBy('create_datetime', 'DESC');
        return $posts;
    }
}
