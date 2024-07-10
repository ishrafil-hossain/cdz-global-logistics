<?php

use App\Http\Controllers\Api\ServiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('service', [ServiceController::class, 'show']);


Route::get('search', [ServiceController::class, 'search']);


Route::get('service/{metaAuthor}', [ServiceController::class, 'showServiceName']);

Route::get('home', [ServiceController::class, 'homeIndex']);

Route::get('CompanyStatistics', [ServiceController::class, 'statisticsIndex']);

Route::get('aboutUsBanner', [ServiceController::class, 'aboutUsbannerIndex']);

Route::get('authorityMessage', [ServiceController::class, 'authorityIndex']);

Route::get('chairmanMessage', [ServiceController::class, 'chairmanIndex']);

Route::get('companyActivities', [ServiceController::class, 'activitiesIndex']);

Route::get('companyMission', [ServiceController::class, 'missionIndex']);

Route::get('companyVision', [ServiceController::class, 'visionIndex']);

Route::get('companyGoal', [ServiceController::class, 'goalIndex']);

Route::get('contactUsBanner', [ServiceController::class, 'bannerIndex']);

Route::get('corporateAddress', [ServiceController::class, 'corporateIndex']);

Route::get('chattogramAddress', [ServiceController::class, 'chattogramIndex']);

Route::post('mail', [ServiceController::class, 'send']);



Route::get('/resource', [ServiceController::class, 'resourceIndex']);


Route::get('/requestquote', [ServiceController::class, 'requestquoteIndex']);
Route::get('/excellenceCdz', [ServiceController::class, 'excellenceIndex']);
Route::get('/faqs', [ServiceController::class, 'faqsIndex']);

Route::get('/blogs', [ServiceController::class, 'blogIndex']);
Route::get('blogs/{blog}', [ServiceController::class, 'getBlog']);





