<?php

namespace App\Http\Controllers;

use App\Models\HomeSection;
use App\Models\Service;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function index(){
        return view('admin.dashboard.dashboard');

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
