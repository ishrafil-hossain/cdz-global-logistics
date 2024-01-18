@extends('layouts.app')
@section('content')
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->

</head>


<body>


    <div class="text-center">
        <h4 class="mt-2 mb-2">Update Company Activities</h4>
        <!-- message -->
        @if(session()->has('message'))
        <p class="alert alert-success text-center mt-4">{{ session()->get('message') }}</p>
        @elseif(session()->has('error'))
        <p class="alert alert-danger text-center mt-4">{{ session()->get('error') }}</p>
        @endif
        <!-- end-message -->

    </div>


    <div class="container">
        <form action="{{route('activities.update')}}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="text" name="activities_update_id" hidden value="{{ $EditActivities->id }}">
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
                            <input type="text" name="title" class="form-control" placeholder="CDZ activities" required value="{{ $EditActivities->title }}">

                        </div>

                        <div class="col-6">
                            <label class="form-label">Short Description<span class="text-danger">*</span></label>
                            <textarea class="form-control" name="short_des" cols="30" rows="4" placeholder=" Our Misson is to provide..." required>{{ $EditActivities->short_des }}</textarea>

                        </div>
                    </div>
                    <div class="row">

                        <div class="col-6">
                            <label class="form-label">Information One<span class="text-danger">*</span></label>
                            <input type="text" name="info_one" class="form-control"  required value="{{ $EditActivities->info_one }}">

                        </div>

                        <div class="col-6">
                            <label class="form-label">Information Two<span class="text-danger">*</span></label>
                            <input type="text" name="info_two" class="form-control" required value="{{ $EditActivities->info_two }}">
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-6">
                            <label class="form-label">Information Three<span class="text-danger">*</span></label>
                            <input type="text" name="info_three" class="form-control" required value="{{ $EditActivities->info_three }}">

                        </div>

                        <div class="col-6">
                            <label class="form-label">Information Four<span class="text-danger">*</span></label>
                            <input type="text" name="info_four" class="form-control" required value="{{ $EditActivities->info_four }}">
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-6">
                            <label class="form-label">Information Five</label>
                            <input type="text" name="info_five" class="form-control"  value="{{ $EditActivities->info_five }}">

                        </div>

                        <div class="col-6">
                            <label class="form-label">Information Six</label>
                            <input type="text" name="info_six" class="form-control" value="{{ $EditActivities->info_six }}">
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-6">
                            <label class="form-label">Information Seven</label>
                            <input type="text" name="info_seven" class="form-control" value="{{ $EditActivities->info_seven }}">

                        </div>

                        <div class="col-6">
                            <label class="form-label">Information Eight</label>
                            <input type="text" name="info_eight" class="form-control" value="{{ $EditActivities->info_eight }}">
                        </div>
                    </div>

                    <br>
                    <h6 style="text-decoration: underline;">Seo Tag</h6>
                    <div class="row">

                        <div class="col-6">

                            <label class="form-label"> Meta Page Title</label>
                            <input type="text" name="pageTitle" class="form-control" value="{{ $EditActivities->pageTitle }}" >

                        </div>
                        <div class="col-6">

                            <label class="form-label"> Meta Description</label>
                            <textarea class="form-control" name="metaDescription" cols="30" rows="4">{{$EditActivities->metaDescription}} </textarea>


                        </div>
                    </div>


                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Meta Keywords</label>
                            <input type="text" name="metaKeywords" class="form-control" value="{{ $EditActivities->metaKeywords }}" >

                        </div>
                        <div class="col-6">
                            <label class="form-label">Meta Author</label>
                            <input type="text" name="metaAuthor" class="form-control" value="{{ $EditActivities->metaAuthor }}" >

                        </div>


                    </div>

                </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="window.location='{{ route('activities.index') }}'" data-bs-dismiss="modal">
                        <i class="fa-solid fa-arrow-left"></i> Back
                    </button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
        </form>
    </div>





</body>

</html>
@endsection