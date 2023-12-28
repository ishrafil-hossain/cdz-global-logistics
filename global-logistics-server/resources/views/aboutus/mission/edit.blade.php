@extends('layouts.app')
@section('content')
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->

</head>


<body>


    <div class="text-center">
        <h4 class="mt-2 mb-2">Update Mission</h4>
        <!-- message -->
        @if(session()->has('message'))
        <p class="alert alert-success text-center mt-4">{{ session()->get('message') }}</p>
        @elseif(session()->has('error'))
        <p class="alert alert-danger text-center mt-4">{{ session()->get('error') }}</p>
        @endif
        <!-- end-message -->

    </div>


    <div class="container">
        <form action="{{route('mission.update')}}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="text" name="mission_update_id" hidden value="{{ $EditMissionValues->id }}">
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
                            <label class="form-label">Title<span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="Our Mission" required value="{{ $EditMissionValues->title }}">

                        </div>

                        <div class="col-6">
                            <label class="form-label">Short Description<span class="text-danger">*</span></label>
                            <textarea class="form-control" name="short_des" cols="30" rows="4" placeholder=" Our Misson is to provide..." required> {{ $EditMissionValues->short_des }}</textarea>

                        </div>
                    </div>
                    <div class="row">

                        <div class="col-6">
                            <label class="form-label">Information One<span class="text-danger">*</span></label>
                            <input type="text" name="info_one" class="form-control" placeholder="Prvide internation Standred services" required value="{{ $EditMissionValues->info_one }}">

                        </div>

                        <div class="col-6">
                            <label class="form-label">Information Two<span class="text-danger">*</span></label>
                            <input type="text" name="info_two" class="form-control" placeholder="Prvide internation Standred services" required value="{{ $EditMissionValues->info_two }}">
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-12">
                            <label class="form-label">Image <span class="text-danger">*</span></label>
                            <input type="file" name="image" class="form-control" value="{{ $EditMissionValues->image }}">
                            <img width="105px" height="55px" id="showImage" src="{{asset('storage/images/aboutus/mission')}}/{{ $EditMissionValues->image }}" alt="image">

                        </div>

                        
                    </div>



                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="window.location='{{ route('mission.index') }}'" data-bs-dismiss="modal">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>





</body>

</html>
@endsection