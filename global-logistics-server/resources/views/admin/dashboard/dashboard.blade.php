@extends('layouts.app')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Dashboard</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="card bg-danger text-white mb-4 ">
                    <div class="card-body">Total Services</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <p class="small text-white"><b>{{ $totalService }}+</b></p>

                      
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-warning text-white mb-4">
                    <div class="card-body">Successful Shipment</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <p class="small text-white"><b>{{ $allStatisticsData->successful_shipment }}+</b></p>
                       
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-success text-white mb-4">
                    <div class="card-body">Total Provider</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <p class="small text-white"><b>{{ $allStatisticsData->total_provider }}+</b></p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-danger text-white mb-4">
                    <div class="card-body">Company Experience</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <p class="small text-white"><b>{{ $allStatisticsData->company_experience }}+</b></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-chart-area me-1"></i>
                        Area Chart Example
                    </div>
                    <div class="card-body"><canvas id="myAreaChart" width="100%" height="40"></canvas></div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-chart-bar me-1"></i>
                        Bar Chart Example
                    </div>
                    <div class="card-body"><canvas id="myBarChart" width="100%" height="40"></canvas></div>
                </div>
            </div>
        </div>
    
    </div>
@endsection
