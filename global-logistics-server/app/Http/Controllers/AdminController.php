<?php

namespace App\Http\Controllers;

use App\Models\HomeSection;
use App\Models\Service;
use App\Models\Statistics;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function index() {
        $allStatisticsData = Statistics::latest()->first();
        $totalService = Service::all()->count();
        return view('admin.dashboard.dashboard', ['allStatisticsData' => $allStatisticsData, 'totalService' => $totalService]);
    }
        //testing for api work
        public function Dashboardindex(){

            $serviceData = Service::with('parentServicemodel')->get();
            $allData = HomeSection::latest()->first();
    
         
    
            return view('welcome',compact('serviceData','allData'));
    
        }
        // //testing for api work
        
    
        public function serviceByName($service_name) {
            $service = Service::with('parentServicemodel')->where('service_name', $service_name)->firstOrFail();
          
        
            return view('test.sevicebyid', compact('service'));
        }
}
