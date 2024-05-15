<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;
use Laravel\Jetstream\Http\Controllers\Livewire\UserProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/', [AdminController::class, 'Dashboardindex']);
Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->prefix('admin')->group(function () {

    //Home section
    Route::get('home/index', [HomeController::class, 'index'])->name('home.index');
    Route::post('home/store', [HomeController::class, 'store'])->name('home.store');
    Route::get('home/edit/{id}', [HomeController::class, 'edit'])->name('home.edit');
    Route::post('home/update', [HomeController::class, 'update'])->name('home.update');
    Route::delete('home/delete', [HomeController::class, 'destroy'])->name('home.delete');


    //statistics
    Route::get('statistics/index', [HomeController::class, 'statisticsIndex'])->name('statistics.index');
    Route::post('statistics/store', [HomeController::class, 'statisticsStore'])->name('statistics.store');
    Route::get('statistics/edit/{id}', [HomeController::class, 'statisticsedit'])->name('statistics.edit');
    Route::post('statistics/update', [HomeController::class, 'statisticsupdate'])->name('statistics.update');
    Route::delete('statistics/delete', [HomeController::class, 'statisticsdestroy'])->name('statistics.delete');

    //About us

    //about us banner
    Route::get('aboutUsbanner/index', [AboutUsController::class, 'aboutUsbannerIndex'])->name('aboutUsbanner.index');
    Route::post('aboutUsbanner/store', [AboutUsController::class, 'aboutUsbannerStore'])->name('aboutUsbanner.store');
    Route::get('aboutUsbanner/edit/{id}', [AboutUsController::class, 'aboutUsbanneredit'])->name('aboutUsbanner.edit');
    Route::post('aboutUsbanner/update', [AboutUsController::class, 'aboutUsbannerupdate'])->name('aboutUsbanner.update');
    Route::delete('aboutUsbanner/delete', [AboutUsController::class, 'aboutUsbannerdestroy'])->name('aboutUsbanner.delete');

    //Managing message
    Route::get('authority/index', [AboutUsController::class, 'authorityIndex'])->name('authority.index');
    Route::post('authority/store', [AboutUsController::class, 'authorityStore'])->name('authority.store');
    Route::get('authority/edit/{id}', [AboutUsController::class, 'authorityedit'])->name('authority.edit');
    Route::post('authority/update', [AboutUsController::class, 'authorityupdate'])->name('authority.update');
    Route::delete('authority/delete', [AboutUsController::class, 'authoritydestroy'])->name('authority.delete');

    //chairman message
    Route::get('chairman/index', [AboutUsController::class, 'chairmanIndex'])->name('chairman.index');
    Route::post('chairman/store', [AboutUsController::class, 'chairmanStore'])->name('chairman.store');
    Route::get('chairman/edit/{id}', [AboutUsController::class, 'chairmanedit'])->name('chairman.edit');
    Route::post('chairman/update', [AboutUsController::class, 'chairmanupdate'])->name('chairman.update');
    Route::delete('chairman/delete', [AboutUsController::class, 'chairmandestroy'])->name('chairman.delete');



    //company activities
    Route::get('activities/index', [AboutUsController::class, 'activitiesIndex'])->name('activities.index');
    Route::post('activities/store', [AboutUsController::class, 'activitiesStore'])->name('activities.store');
    Route::get('activities/edit/{id}', [AboutUsController::class, 'activitiesedit'])->name('activities.edit');
    Route::post('activities/update', [AboutUsController::class, 'activitiesupdate'])->name('activities.update');
    Route::delete('activities/delete', [AboutUsController::class, 'activitiesdestroy'])->name('activities.delete');

    // Mission
    Route::get('mission/index', [AboutUsController::class, 'missionIndex'])->name('mission.index');
    Route::post('mission/store', [AboutUsController::class, 'missionStore'])->name('mission.store');
    Route::get('mission/edit/{id}', [AboutUsController::class, 'missionedit'])->name('mission.edit');
    Route::post('mission/update', [AboutUsController::class, 'missionupdate'])->name('mission.update');
    Route::delete('mission/delete', [AboutUsController::class, 'missiondestroy'])->name('mission.delete');

    //vision
    Route::get('vision/index', [AboutUsController::class, 'visionIndex'])->name('vision.index');
    Route::post('vision/store', [AboutUsController::class, 'visionStore'])->name('vision.store');
    Route::get('vision/edit/{id}', [AboutUsController::class, 'visionedit'])->name('vision.edit');
    Route::post('vision/update', [AboutUsController::class, 'visionupdate'])->name('vision.update');
    Route::delete('vision/delete', [AboutUsController::class, 'visiondestroy'])->name('vision.delete');

    //Goal
    Route::get('goal/index', [AboutUsController::class, 'goalIndex'])->name('goal.index');
    Route::post('goal/store', [AboutUsController::class, 'goalStore'])->name('goal.store');
    Route::get('goal/edit/{id}', [AboutUsController::class, 'goaledit'])->name('goal.edit');
    Route::post('goal/update', [AboutUsController::class, 'goalupdate'])->name('goal.update');
    Route::delete('goal/delete', [AboutUsController::class, 'goaldestroy'])->name('goal.delete');

    //excellence CDZ
    Route::get('excellence/index', [AboutUsController::class, 'excellenceIndex'])->name('excellence.index');
    Route::post('excellence/store', [AboutUsController::class, 'excellenceStore'])->name('excellence.store');
    Route::get('excellence/edit/{id}', [AboutUsController::class, 'excellenceedit'])->name('excellence.edit');
    Route::post('excellence/update', [AboutUsController::class, 'excellenceupdate'])->name('excellence.update');
    Route::delete('excellence/delete', [AboutUsController::class, 'excellencedestroy'])->name('excellence.delete');

    //Request a Quote
    Route::get('requestquote/index', [AboutUsController::class, 'requestquoteIndex'])->name('requestquote.index');
    Route::post('requestquote/store', [AboutUsController::class, 'requestquoteStore'])->name('requestquote.store');
    Route::get('requestquote/edit/{id}', [AboutUsController::class, 'requestquoteedit'])->name('requestquote.edit');
    Route::post('requestquote/update', [AboutUsController::class, 'requestquoteupdate'])->name('requestquote.update');
    Route::delete('requestquote/delete', [AboutUsController::class, 'requestquotedestroy'])->name('requestquote.delete');

    //Faqs
    Route::get('faqs/index', [AboutUsController::class, 'faqsIndex'])->name('faqs.index');
    Route::post('faqs/store', [AboutUsController::class, 'faqsStore'])->name('faqs.store');
    Route::get('faqs/edit/{id}', [AboutUsController::class, 'faqsEdit'])->name('faqs.edit');
    Route::post('faqs/update', [AboutUsController::class, 'faqsUpdate'])->name('faqs.update');
    Route::delete('faqs/delete', [AboutUsController::class, 'faqsDestroy'])->name('faqs.delete');

    //resources and sharing
    Route::get('resource/index', [AboutUsController::class, 'resourceIndex'])->name('resource.index');
    Route::post('resource/store', [AboutUsController::class, 'resourceStore'])->name('resource.store');
    Route::get('resource/edit/{id}', [AboutUsController::class, 'resourceedit'])->name('resource.edit');
    Route::post('resource/update', [AboutUsController::class, 'resourceupdate'])->name('resource.update');
    Route::delete('resource/delete', [AboutUsController::class, 'resourcedestroy'])->name('resource.delete');


    //servce
    Route::get('service/index', [ServiceController::class, 'index'])->name('service.index');
    Route::post('service/store', [ServiceController::class, 'store'])->name('service.store');
    Route::get('service/edit/{id}', [ServiceController::class, 'edit'])->name('service.edit');
    Route::post('service/update', [ServiceController::class, 'update'])->name('service.update');
    Route::delete('services/delete', [ServiceController::class, 'destroy'])->name('services.delete');



    //parent Service
    Route::get('parentService/index', [ServiceController::class, 'parentServiceIndex'])->name('parentService.index');
    Route::post('parentService/store', [ServiceController::class, 'parentServiceStore'])->name('parentService.store');
    Route::get('parentService/edit/{id}', [ServiceController::class, 'parentServiceedit'])->name('parentService.edit');
    Route::post('parentService/update', [ServiceController::class, 'parentServiceUpdate'])->name('parentService.update');
    Route::delete('parentService/delete', [ServiceController::class, 'parentServicedestroy'])->name('parentService.delete');


    //Contact
    Route::get('banner/index', [ContactController::class, 'bannerIndex'])->name('banner.index');
    Route::post('banner/store', [ContactController::class, 'bannerStore'])->name('banner.store');
    Route::get('banner/edit/{id}', [ContactController::class, 'banneredit'])->name('banner.edit');
    Route::post('banner/update', [ContactController::class, 'bannerupdate'])->name('banner.update');
    Route::delete('banner/delete', [ContactController::class, 'bannerdestroy'])->name('banner.delete');

    //Corporate office
    Route::get('corporate/index', [ContactController::class, 'corporateIndex'])->name('corporate.index');
    Route::post('corporate/store', [ContactController::class, 'corporateStore'])->name('corporate.store');
    Route::get('corporate/edit/{id}', [ContactController::class, 'corporatebanneredit'])->name('corporate.edit');
    Route::post('corporate/update', [ContactController::class, 'corporatebannerupdate'])->name('corporate.update');
    Route::delete('corporate/delete', [ContactController::class, 'corporatebannerdestroy'])->name('corporate.delete');

    //Chottogram office
    Route::get('chattogram/index', [ContactController::class, 'chattogramIndex'])->name('chattogram.index');
    Route::post('chattogram/store', [ContactController::class, 'chattogramStore'])->name('chattogram.store');
    Route::get('chattogram/edit/{id}', [ContactController::class, 'chattogramedit'])->name('chattogram.edit');
    Route::post('chattogram/update', [ContactController::class, 'chattogramupdate'])->name('chattogram.update');
    Route::delete('chattogram/delete', [ContactController::class, 'chattogramdestroy'])->name('chattogram.delete');

    //Blog

    Route::get('blog/index', [BlogController::class, 'blogIndex'])->name('blog.index');
    Route::post('/blogs/store', [BlogController::class, 'store'])->name('blogs.store');
    Route::get('blogs/edit/{id}', [BlogController::class, 'edit'])->name('blogs.edit');
    Route::post('blogs/update', [BlogController::class, 'update'])->name('blogs.update');
    Route::delete('blogs/delete', [BlogController::class, 'destroy'])->name('blogs.delete');
    Route::get('/blogs/{id}/edit', [BlogController::class, 'edit'])->name('blogs.edit');

    // // Update a blog
    // Route::post('/blogs/{id}', [BlogController::class, 'update'])->name('blogs.update');

    // // Delete a blog
    // Route::delete('/blogs/{id}', [BlogController::class, 'destroy'])->name('blogs.destroy');

    //profile seeting
    Route::get('profile/index', [UserProfileController::class, 'show'])->name('profile.index');
    Route::middleware(['auth'])->group(function () {
        Route::put('/user/update', [UserProfileController::class, 'update'])->name('user.update');
    });

    Route::get('service/{service_name}', [AdminController::class, 'serviceByName'])->name('service.idby');
});
