<?php

namespace App\Http\Controllers\admin;

use App\Models\Post;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PreviewController extends Controller
{
    public function show($slug){

        $post = Post::where('slug', $slug)->first();
        if(is_null($post)){
            abort(404);
        }
        return view('page', compact('post'));

    }
}
