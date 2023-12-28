@extends('layouts.app')
@section('content')
    <!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->

</head>


<body>


<div class="text-center">
    <h4 class="mt-2 mb-2">Update Resource</h4>
    <!-- message -->
    @if(session()->has('message'))
        <p class="alert alert-success text-center mt-4">{{ session()->get('message') }}</p>
    @elseif(session()->has('error'))
        <p class="alert alert-danger text-center mt-4">{{ session()->get('error') }}</p>
@endif
<!-- end-message -->

</div>


<div class="container">
    <form action="{{route('resource.update')}}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="text" name="resource_update_id" hidden value="{{ $EditResourceValues->id }}">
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
                        <input type="text" name="title" class="form-control" placeholder="About US" required value="{{ $EditResourceValues->title }}">

                    </div>

                    <div class="col-6">
                        <label class="form-label">Sub Title<span class="text-danger">*</span></label>
                        <input type="text" name="sub_title" class="form-control" placeholder="About US" required value="{{ $EditResourceValues->sub_title }}">

                    </div>
                </div>
                <div class="row">

                    <div class="col-12">
                        <label class="form-label">Resource Banner<span class="text-danger">*</span></label>
                        <input type="file" name="banner" class="form-control" value="{{ $EditResourceValues->banner }}">
                        <img width="105px" height="55px" id="showImage" src="{{asset('storage/images/ResourceBanner')}}/{{ $EditResourceValues->banner }}" alt="image">

                    </div>



                </div>

                <br>

                <div class="row">

                    <div class="col-12">
                        <label class="form-label"> Profile Title<span class="text-danger">*</span></label>
                        <input type="text" name="company_profile_title" class="form-control" value="{{ $EditResourceValues->company_profile_title }}" required>

                    </div>


                    <div class="col-6">

                        <label class="form-label">Company Profile Pdf</label>
                        <input type="file" name="company_profile_pdf"  class="form-control"  value="{{ $EditResourceValues->company_profile_pdf }}">


                    </div>
                    <div class="col-6">

                        <label class="form-label"> Profile Description</label>
                        <textarea class="form-control" name="company_profile_description"  cols="30" rows="4">{{ $EditResourceValues->company_profile_description }}</textarea>


                    </div>
                </div>
                <br>

                <div class="row">

                    <div class="col-12">
                        <label class="form-label"> Brochure Title<span class="text-danger">*</span></label>
                        <input type="text" name="company_brochure_title" class="form-control" value="{{ $EditResourceValues->company_brochure_title }}" required>

                    </div>

                    <div class="col-6">

                        <label class="form-label">Company Brochure pdf</label>
                        <input type="file" name="company_brochure_pdf" class="form-control" value="{{ $EditResourceValues->company_brochure_pdf }}">

                    </div>
                    <div class="col-6">

                        <label class="form-label"> Brochure Ddescription</label>
                        <textarea class="form-control" name="company_brochure_description" cols="30" rows="4">{{ $EditResourceValues->company_brochure_description }}</textarea>


                    </div>
                </div>


            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="window.location='{{ route('resource.index') }}'" data-bs-dismiss="modal">
                <i class="fa-solid fa-arrow-left"></i> Back
            </button>
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>





</body>

</html>
@endsection
