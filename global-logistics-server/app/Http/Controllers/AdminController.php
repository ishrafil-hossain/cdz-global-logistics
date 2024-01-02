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
    
}
