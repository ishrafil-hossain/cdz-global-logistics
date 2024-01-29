@extends('layouts.app')
@section('content')
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->

</head>


<body>


    <div class="text-center">
        <h4 class="mt-2 mb-2">Update Excellence CDZ</h4>
        <!-- message -->
        @if(session()->has('message'))
        <p class="alert alert-success text-center mt-4">{{ session()->get('message') }}</p>
        @elseif(session()->has('error'))
        <p class="alert alert-danger text-center mt-4">{{ session()->get('error') }}</p>
        @endif
        <!-- end-message -->

    </div>


    <div class="container">
        <form action="{{route('excellence.update')}}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="text" name="excellence_update_id" hidden value="{{ $EditexcellenceValues->id }}">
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
                            <input type="text" name="title" class="form-control" required value="{{ $EditexcellenceValues->title }}">

                        </div>
                        <div class="col-6">
                            <label class="form-label">Banner<span class="text-danger">*</span></label>
                            <input type="file" name="banner" class="form-control" value="{{ $EditexcellenceValues->banner }}">
                            <img width="105px" height="55px" id="showImage" src="{{asset('images/excellenceBanner')}}/{{ $EditexcellenceValues->banner }}" alt="image">
    
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-6">
                            <label class="form-label">Banner Title<span class="text-danger">*</span></label>
                            <input type="text" name="banner_title" class="form-control" required value="{{ $EditexcellenceValues->banner_title }}">

                        </div>
                        <div class="col-6">
                            <label class="form-label">Top Image<span class="text-danger">*</span></label>
                            <input type="file" name="top_image" class="form-control" value="{{ $EditexcellenceValues->top_image }}">
                            <img width="105px" height="55px" id="showImage" src="{{asset('images/excellenceTopimage')}}/{{ $EditexcellenceValues->top_image }}" alt="image">
    
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-12">
                            <label class="form-label">Main Title<span class="text-danger">*</span></label>
                            <input type="text" name="main_title" class="form-control"  required value="{{ $EditexcellenceValues->main_title }}">

                        </div>

                    </div>
                    <div class="row">

                        <div class="col-6">
                            <label class="form-label">Info One<span class="text-danger">*</span></label>
                            <input type="text" name="info_one" class="form-control"  required value="{{ $EditexcellenceValues->info_one }}">

                        </div>

                        <div class="col-6">
                            <label class="form-label">Info Two<span class="text-danger">*</span></label>
                            <input type="text" name="info_two" class="form-control" required value="{{ $EditexcellenceValues->info_two }}">
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-6">
                            <label class="form-label">Info Three<span class="text-danger">*</span></label>
                            <input type="text" name="info_three" class="form-control" required value="{{ $EditexcellenceValues->info_three }}">

                        </div>

                        <div class="col-6">
                            <label class="form-label">Info Four<span class="text-danger">*</span></label>
                            <input type="text" name="info_four" class="form-control" required value="{{ $EditexcellenceValues->info_four }}">
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-6">
                            <label class="form-label">Info Five<span class="text-danger">*</span></label>
                            <input type="text" name="info_five" class="form-control" required value="{{ $EditexcellenceValues->info_five }}">

                        </div>

                        <div class="col-6">
                            <label class="form-label">Info Six</label>
                            <input type="text" name="info_six" class="form-control" value="{{ $EditexcellenceValues->info_six }}">
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-6">
                            <label class="form-label">Info Seven</label>
                            <input type="text" name="info_seven" class="form-control" value="{{ $EditexcellenceValues->info_seven }}">

                        </div>

                        <div class="col-6">
                            <label class="form-label">Info Eight</label>
                            <input type="text" name="info_eight" class="form-control" value="{{ $EditexcellenceValues->info_eight }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Info Nine</label>
                            <input type="text" name="info_nine" class="form-control" value="{{ $EditexcellenceValues->info_nine }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Info Ten</label>
                            <input type="text" name="info_ten" class="form-control" value="{{ $EditexcellenceValues->info_ten }}">
                        </div>
                    </div>

                    <br>
                    <h6 style="text-decoration: underline;">Seo Tag</h6>
                    <div class="row">

                        <div class="col-6">

                            <label class="form-label"> Meta Page Title</label>
                            <input type="text" name="pageTitle" class="form-control" value="{{ $EditexcellenceValues->pageTitle }}" >

                        </div>
                        <div class="col-6">

                            <label class="form-label"> Meta Description</label>
                            <textarea class="form-control" name="metaDescription" cols="30" rows="4">{{$EditexcellenceValues->metaDescription}} </textarea>


                        </div>
                    </div>


                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Meta Keywords</label>
                            <input type="text" name="metaKeywords" class="form-control" value="{{ $EditexcellenceValues->metaKeywords }}" >

                        </div>
                        <div class="col-6">
                            <label class="form-label">Meta Author</label>
                            <input type="text" name="metaAuthor" class="form-control" value="{{ $EditexcellenceValues->metaAuthor }}" >

                        </div>


                    </div>

                </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="window.location='{{ route('excellence.index') }}'" data-bs-dismiss="modal">
                        <i class="fa-solid fa-arrow-left"></i> Back
                    </button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
        </form>
    </div>





</body>

</html>
@endsection