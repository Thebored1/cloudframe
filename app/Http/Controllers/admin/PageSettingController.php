<?php

namespace App\Http\Controllers\admin;

use App\Models\Page;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PageCategory;
use Illuminate\Support\Facades\Validator;

class PageSettingController extends Controller
{
    public function create(){
        $pages = Page::with(['categories','categories.category'])->get();
        $categories = Category::get();
        return view('admin.pagesettings.create', compact('pages', 'categories'));
    }

    public function save(Request $request){

        $validator = Validator::make($request->all(), [
            'page' => 'required',
            'categories' => 'required|array|min:1'
        ]);
 
        if ($validator->fails()) {
            return redirect()->route('admin.pagesetting.create')->withInput()->withErrors($validator);
        }

        try {

            
                $page = Page::find($request->page);
                $this->sync($page, $request->categories);

                
        } catch(\Exception $e){
            return redirect()->route('admin.pagesetting.create')->withInput()->with('error', 'There is some error generated.' . $e->getMessage());
        }

        return redirect()->route('admin.pagesetting.create')->with('success', 'Page setting saved successfully.');


    }

    public function update(String $id)
    {
        $pages = Page::with(['categories','categories.category'])->get();
        $cpage = Page::with(['categories','categories.category'])->findOrFail($id);
        $categories = Category::get();
        return view('admin.pagesettings.update', compact('pages', 'cpage', 'categories'));
    }

    public function delete(String $id){
        try {
            
            PageCategory::where('page_id', $id)->delete();

        } catch(\Exception $e){
            return redirect()->route('admin.pagesetting.create')->with('error', 'There is some error generated.' . $e->getMessage());
        }

        return redirect()->route('admin.pagesetting.create')->with('success', 'Page setting deleted successfully.');
    }

    protected function sync($page, $categories){

        PageCategory::where('page_id', $page->id)->whereNotIn('category_id', $categories)->delete();
        foreach($categories as $category){
            $chk = PageCategory::where('page_id', $page->id)->where('category_id', $category);
            if(!$chk->exists()){
                $pc = new PageCategory;
                $pc->page_id = $page->id;
                $pc->category_id = $category;
                $pc->save();
            }
        }
       
    }
}
