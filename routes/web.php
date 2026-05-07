<?php

use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\PageSettingController;
use App\Http\Controllers\admin\PostController;
use App\Http\Controllers\admin\RoleController;
use App\Http\Controllers\admin\TagController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\PreviewController;
use App\Http\Controllers\website\PageController;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::get('/index', function () {
    //dd(Hash::make('12345678'));
    return view('welcome');
})->name('index');
Route::get('/test', [TestController::class, 'test'])->name('test');

/** New */
Route::get('pro-services', [PageController::class, 'proServices'])->name('proServices');
Route::get('about', [PageController::class, 'about'])->name('about');
Route::get('cost', [PageController::class, 'cost'])->name('cost');
Route::get('continuity', [PageController::class, 'continuity'])->name('continuity');
Route::get('innovation', [PageController::class, 'innovation'])->name('innovation');
Route::get('products-2', [PageController::class, 'product'])->name('product');
Route::get('help', [PageController::class, 'help'])->name('help');
Route::get('thankyou', [PageController::class, 'thankyou'])->name('thankyou');
Route::get('videos', [PageController::class, 'videos'])->name('videos');

/** Old */
Route::get('/', [PageController::class, 'home'])->name('home');
// Route::get('/home-redesign', [PageController::class, 'homeRedesign'])->name('homeRedesign');
// Route::get('/customers', [PageController::class, 'customers'])->name('customers');
Route::get('/partners', [PageController::class, 'partners'])->name('partners');
Route::get('partners/{slug}', [PageController::class, 'singlePartner'])->name('singlePartner');
// Route::get('/open-positions', [PageController::class, 'openPositions'])->name('openPositions');
Route::get('/resources', [PageController::class, 'resources'])->name('resources');
Route::get('/resource/{slug}', [PageController::class, 'resource'])->name('singlePost');
Route::get('/team', [PageController::class, 'team'])->name('team');
// Route::get('/download', [PageController::class, 'download'])->name('download');
Route::get('/contact-us', [PageController::class, 'contactus'])->name('contact');
Route::post('/contact-us', [PageController::class, 'contactus_email'])->name('contact.email');
Route::get('/CFModernizationSuite', [PageController::class, 'codeNavigator'])->name('codeNavigator');
Route::get('/codenavigator-app', [PageController::class, 'codeNavigatorApp'])->name('codeNavigator.app');
Route::get('/CodeNavigator', [PageController::class, 'codeNavigatorDetail'])->name('codeNavigatorDetail');
Route::get('/atlas', [PageController::class, 'atlas'])->name('atlas');
Route::get('/atlas-contact', [PageController::class, 'atlasContact'])->name('atlasContact');
Route::post('/atlas-contact', [PageController::class, 'atlasContactEmail'])->name('atlasContact.email');
Route::get('/atlas-thankyou', [PageController::class, 'atlasThankyou'])->name('atlasThankyou');
Route::get('/privacy-policy', [PageController::class, 'privacypolicy'])->name('privacypolicy');
Route::get('/isgawards', [PageController::class, 'isgAwards'])->name('isgAwards');


// Admin Routes Protected by auth
Route::middleware(['auth'])->group(function () {

    Route::get('admin/dashboard/', [DashboardController::class, 'view'])->name('admin.dashboard');

    /** Role */
    Route::get('admin/role/', [RoleController::class, 'create'])->name('admin.role.create');
    Route::post('admin/role/', [RoleController::class, 'save'])->name('admin.role.save');
    Route::get('admin/role/list', [RoleController::class, 'list'])->name('admin.role.list');
    Route::get('admin/role/update/{id}', [RoleController::class, 'update'])->name('admin.role.update');
    Route::get('admin/role/delete/{id}', [RoleController::class, 'delete'])->name('admin.role.delete');

    /** User */
    Route::get('admin/user/', [UserController::class, 'create'])->name('admin.user.create');
    Route::post('admin/user/', [UserController::class, 'save'])->name('admin.user.save');
    Route::get('admin/user/list', [UserController::class, 'list'])->name('admin.user.list');
    Route::get('admin/user/update/{id}', [UserController::class, 'update'])->name('admin.user.update');
    //Route::get('admin/user/deleteview/{id}', [UserController::class, 'viewdelete'])->name('admin.user.delete-view');
    //Route::get('admin/user/viewdelete/{id}', [UserController::class, 'viewdelete'])->name('admin.user.viewdelete');
    Route::get('admin/user/delete/{id}', [UserController::class, 'destroy'])->name('admin.user.destroy');
    Route::post('admin/user/delete', [UserController::class, 'destroysubmit'])->name('admin.user.destroysubmit');

    /** Tags */
    Route::get('admin/tag/', [TagController::class, 'create'])->name('admin.tag.create');
    Route::post('admin/tag/', [TagController::class, 'save'])->name('admin.tag.save');
    Route::get('admin/tag/list', [TagController::class, 'list'])->name('admin.tag.list');
    Route::get('admin/tag/update/{id}', [TagController::class, 'update'])->name('admin.tag.update');
    Route::get('admin/tag/delete/{id}', [TagController::class, 'delete'])->name('admin.tag.delete');

    /** Category */
    Route::get('admin/category/', [CategoryController::class, 'create'])->name('admin.category.create');
    Route::post('admin/category/', [CategoryController::class, 'save'])->name('admin.category.save');
    Route::get('admin/category/list', [CategoryController::class, 'list'])->name('admin.category.list');
    Route::get('admin/category/update/{id}', [CategoryController::class, 'update'])->name('admin.category.update');
    Route::get('admin/category/delete/{id}', [CategoryController::class, 'delete'])->name('admin.category.delete');

    /** Page Setting */
    Route::get('admin/page-setting/', [PageSettingController::class, 'create'])->name('admin.pagesetting.create');
    Route::post('admin/page-setting/', [PageSettingController::class, 'save'])->name('admin.pagesetting.save');
    Route::get('admin/page-setting/update/{id}', [PageSettingController::class, 'update'])->name('admin.pagesetting.update');
    Route::get('admin/page-setting/delete/{id}', [PageSettingController::class, 'delete'])->name('admin.pagesetting.delete');

    /** Post */
    Route::get('admin/post/', [PostController::class, 'create'])->name('admin.post.create');
    Route::post('admin/post/', [PostController::class, 'save'])->name('admin.post.save');
    Route::get('admin/post/list', [PostController::class, 'list'])->name('admin.post.list');
    Route::get('admin/post/update/{id}', [PostController::class, 'update'])->name('admin.post.update');
    Route::get('admin/post/delete/{id}', [PostController::class, 'delete'])->name('admin.post.delete');
    //CKEditor ckeditor.upload
    Route::post('ckeditor/upload/', [PostController::class, 'ckeditorupload'])->name('ckeditor.upload');


    //Testing
    Route::get('admin/post-preview/{slug}', [PreviewController::class, 'show'])->name('post.show');



});
