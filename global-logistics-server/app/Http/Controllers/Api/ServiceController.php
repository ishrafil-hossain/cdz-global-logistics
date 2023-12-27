<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AboutUsbanner;
use App\Models\Activities;
use App\Models\Authority;
use App\Models\Contact\Banner;
use App\Models\Contact\ChattogramOffice;
use App\Models\Contact\CorporateOffice;
use App\Models\Goal;
use App\Models\HomeSection;
use App\Models\Mission;
use App\Models\Service;
use App\Models\Statistics;
use App\Models\Vision;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function show()
    {
        $serviceData = Service::with('parentServicemodel')->get();

        return response()->json([
            'success' => true,
            'service' => $serviceData,
        ]);
    }


   // http://127.0.0.1:8000/api/search?search=dolorum

    public function search(Request $request)
    {
        $search = $request->input('search');
    
        $serchData = Service::when($search, function ($query, $search) {
            return $query->where('service_name', 'like', '%' . $search . '%')
                         ->orWhere('sub_title', 'like', '%' . $search . '%')
                         ->orWhere('short_description', 'like', '%' . $search . '%')
                         ->orWhere('hover_description', 'like', '%' . $search . '%')
                         ->orWhere('main_title', 'like', '%' . $search . '%');
                        
        })->get();
    
        return response()->json([
            'success' => true,
            'serchData' => $serchData,
        ]);
    }
    
    public function showServiceName($service_name)
    {

        $service = Service::with('parentServicemodel')->where('service_name', $service_name)->firstOrFail();
        return response()->json([
            'success' => true,
        
            'service' => $service,
        ]);
    }

    public function homeIndex()
    {
        $allData = HomeSection::latest()->first();
        return response()->json([
            'success' => true,
            'allData' => $allData,
        ]);
    }

    public function statisticsIndex()
    {
        $allStatistics = Statistics::latest()->first();
        return response()->json([
            'success' => true,
            'allStatistics' => $allStatistics,
        ]);
    }

    public function aboutUsbannerIndex()
    {
        $aboutUsBannerlData = AboutUsbanner::latest()->first();

        return response()->json([
            'success' => true,
            'aboutUsBannerlData' => $aboutUsBannerlData,
        ]);
    }

    public function authorityIndex()
    {
        $AuthorityData = Authority::latest()->first();

        return response()->json([
            'success' => true,
            'AuthorityData' => $AuthorityData,
        ]);
    }

    //cpmpany activities

    public function activitiesIndex()
    {
        $ActivitieslData = Activities::latest()->first();

        return response()->json([
            'success' => true,
            'ActivitieslData' => $ActivitieslData,
        ]);
    }

    public function missionIndex()
    {
        $missionData = Mission::latest()->first();

        return response()->json([
            'success' => true,
            'missionData' => $missionData,
        ]);
    }

    public function visionIndex()
    {
        $visionData = Vision::latest()->first();

        return response()->json([
            'success' => true,
            'visionData' => $visionData,
        ]);
    }

    public function goalIndex()
    {
        $goalData = Goal::latest()->first();

        return response()->json([
            'success' => true,
            'goalData' => $goalData,
        ]);
    }

    //contact us banner
    public function bannerIndex()
    {
        $bannerData = Banner::latest()->first();

        return response()->json([
            'success' => true,
            'bannerData' => $bannerData,
        ]);
    }

    //corporate address
    public function corporateIndex()
    {
        $corporateOfficeData = CorporateOffice::latest()->first();

        return response()->json([
            'success' => true,
            'corporateOfficeData' => $corporateOfficeData,
        ]);
    }

    //chattogram address
    public function chattogramIndex()
    {


        $chattagramData = ChattogramOffice::latest()->first();
        return response()->json([
            'success' => true,
            'chattagramData' => $chattagramData,
        ]);
    }
}
