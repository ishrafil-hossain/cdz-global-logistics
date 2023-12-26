@extends('layouts.app')
@section('content')
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->

</head>


<body>


    <div class="text-center">
        <h4 class="mt-2 mb-2">Update Home Section</h4>
        <!-- message -->
        @if(session()->has('message'))
        <p class="alert alert-success text-center mt-4">{{ session()->get('message') }}</p>
        @elseif(session()->has('error'))
        <p class="alert alert-danger text-center mt-4">{{ session()->get('error') }}</p>
        @endif
        <!-- end-message -->

    </div>


    <div class="container">
        <form action="{{ route('home.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="text" name="home_id" hidden value="{{ $EditHomeValues->id }}">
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
                            <input type="text" name="title" class="form-control" value="{{ $EditHomeValues->title }}" required>

                        </div>
                        <div class="col-6">
                            <label class="form-label">Sub Title<span class="text-danger">*</span></label>
                            <input type="text" name="sub_title" class="form-control" value="{{ $EditHomeValues->sub_title }}" required>

                        </div>


                    </div>
                    <div class="row">
                        <div class="col-12">
                            <label class="form-label">Banner<span class="text-danger">*</span></label>
                            <input type="file" name="banner" class="form-control" value="{{ $EditHomeValues->banner }}">
                            <img width="105px" height="55px" id="showImage" src="{{asset('storage/images')}}/{{ $EditHomeValues->banner }}" alt="image">
                        </div>

                    </div>

                    <br>
                    <h6 style="text-decoration: underline;">Seo Tag</h6>
                    <div class="row">

                        <div class="col-6">

                            <label class="form-label"> Meta Page Title</label>
                            <input type="text" name="pageTitle" class="form-control" value="{{ $EditHomeValues->pageTitle }}" >

                        </div>
                        <div class="col-6">

                            <label class="form-label"> Meta Description</label>
                            <textarea class="form-control" name="metaDescription" cols="30" rows="4">{{$EditHomeValues->metaDescription}} </textarea>


                        </div>
                    </div>


                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Meta Keywords</label>
                            <input type="text" name="metaKeywords" class="form-control" value="{{ $EditHomeValues->metaKeywords }}" >

                        </div>
                        <div class="col-6">
                            <label class="form-label">Meta Author</label>
                            <input type="text" name="metaAuthor" class="form-control" value="{{ $EditHomeValues->metaAuthor }}" >

                        </div>


                    </div>

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="window.location='{{ route('home.index') }}'" data-bs-dismiss="modal">
                <i class="fa-solid fa-arrow-left"></i> Back
                </button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>





</body>

</html>
@endsection