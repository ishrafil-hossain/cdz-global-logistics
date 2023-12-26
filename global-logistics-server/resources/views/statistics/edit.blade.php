@extends('layouts.app')
@section('content')
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->

</head>


<body>


    <div class="text-center">
        <h4 class="mt-2 mb-2">Update Statistics</h4>
        <!-- message -->
        @if(session()->has('message'))
        <p class="alert alert-success text-center mt-4">{{ session()->get('message') }}</p>
        @elseif(session()->has('error'))
        <p class="alert alert-danger text-center mt-4">{{ session()->get('error') }}</p>
        @endif
        <!-- end-message -->

    </div>


    <div class="container">
        <form action="{{route('statistics.update')}}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="text" name="EditStatisticsForm_id" hidden value="{{ $EditStatisticsValues->id }}">
            <div class="modal-body">
                <div class="message">
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>

                <div class="border p-3 rounded">


                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Client Satisfaction<span class="text-danger">*</span></label>
                            <input type="number" name="client_satisfaction" class="form-control" value="{{ $EditStatisticsValues->client_satisfaction }}" required>

                        </div>
                        <div class="col-6">
                            <label class="form-label">Successful Shipment<span class="text-danger">*</span></label>
                            <input type="number" name="successful_shipment" class="form-control" value="{{ $EditStatisticsValues->successful_shipment }}" required>

                        </div>


                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Total Providers<span class="text-danger">*</span></label>
                            <input type="number" name="total_provider" class="form-control" value="{{ $EditStatisticsValues->total_provider }}" required>

                        </div>
                        <div class="col-6">
                            <label class="form-label">Company Experience<span class="text-danger">*</span></label>
                            <input type="number" name="company_experience" class="form-control" value="{{ $EditStatisticsValues->company_experience }}" required>

                        </div>


                    </div>

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="window.location='{{ route('statistics.index') }}'" data-bs-dismiss="modal">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>





</body>

</html>
@endsection