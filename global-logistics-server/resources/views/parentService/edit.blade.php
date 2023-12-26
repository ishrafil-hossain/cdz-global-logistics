@extends('layouts.app')
@section('content')
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->

</head>


<body>


    <div class="text-center">
        <h4 class="mt-2 mb-2">Update Service Includes</h4>
        <!-- message -->
        @if(session()->has('message'))
        <p class="alert alert-success text-center mt-4">{{ session()->get('message') }}</p>
        @elseif(session()->has('error'))
        <p class="alert alert-danger text-center mt-4">{{ session()->get('error') }}</p>
        @endif
        <!-- end-message -->

    </div>


    <div class="container" style="width: 50%;">
        <form action="{{ route('parentService.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="text" name="serviceIncludes_id" hidden value="{{ $EditServiceValues->id }}">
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

                        <div class="col-12">
                            <label class="form-label">Service Includes <span class="text-danger">*</span></label>
                            <input type="text" name="service_includes" class="form-control" value="{{ $EditServiceValues->service_includes }}" required>
                        </div>
                    </div>

                  

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="window.location='{{ route('parentService.index') }}'" data-bs-dismiss="modal">
                <i class="fa-solid fa-arrow-left"></i> Back
                </button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>





</body>

</html>
@endsection