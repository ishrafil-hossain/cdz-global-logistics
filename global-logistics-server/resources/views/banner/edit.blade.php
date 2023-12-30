@extends('layouts.app')
@section('content')

<body>

    <div class="text-center">
        <h4 class="mt-2 mb-2">Update ContactUs Banner</h4>
        <!-- message -->
        @if(session()->has('message'))
        <p class="alert alert-success text-center mt-4">{{ session()->get('message') }}</p>
        @elseif(session()->has('error'))
        <p class="alert alert-danger text-center mt-4">{{ session()->get('error') }}</p>
        @endif
        <!-- end-message -->
    </div>

    <div class="container">
        <form action="{{ route('banner.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="text" name="banner_update_id" hidden value="{{ $EditBannerValues->id }}">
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
                            <input type="text" name="title" class="form-control" value="{{ $EditBannerValues->title }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Sub Title<span class="text-danger">*</span></label>
                            <input type="text" name="sub_title" class="form-control" value="{{ $EditBannerValues->sub_title }}" required>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-12">
                            <label class="form-label">Banner<span class="text-danger">*</span></label>
                            <input type="file" name="banner" class="form-control" value="{{ $EditBannerValues->banner }}">
                            <img width="105px" height="55px" id="showImage" src="{{asset('storage/images/contactBanner')}}/{{ $EditBannerValues->banner }}" alt="image">
                        </div>

                    </div>


                    <div class="row">


                        <div class="col-6">
                            <label class="form-label">Office Address<span class="text-danger">*</span></label>
                            <input type="text" name="office_address" class="form-control" value="{{ $EditBannerValues->office_address }}" required>

                        </div>
                        <div class="col-6">
                            <label class="form-label">Office Phone One<span class="text-danger">*</span></label>
                            <input type="number" name="office_phone_one" class="form-control" value="{{ $EditBannerValues->office_phone_one }}" required>

                        </div>

                    </div>
                    <div class="row">


                        <div class="col-6">
                            <label class="form-label">Office Phone Two<span class="text-danger">*</span></label>
                            <input type="number" name="office_phone_two" class="form-control" value="{{ $EditBannerValues->office_phone_two }}" required>

                        </div>
                        <div class="col-6">
                            <label class="form-label">Office Mail<span class="text-danger">*</span></label>
                            <input type="email" name="office_mail" class="form-control" value="{{ $EditBannerValues->office_mail }}" required>

                        </div>

                    </div>
                    <div class="row">


                        <div class="col-6">
                            <label class="form-label">Facebook Link</label>
                            <input type="text" name="facebook" class="form-control" value="{{ $EditBannerValues->facebook }}">

                        </div>
                        <div class="col-6">
                            <label class="form-label">Linkedin Link</label>
                            <input type="text" name="linkedin" class="form-control"value="{{ $EditBannerValues->linkedin }}" >

                        </div>

                    </div>

                    <div class="row">


                        <div class="col-6">
                            <label class="form-label">Whatsapp Number</label>
                            <input type="number" name="whatsapp_number" class="form-control" value="{{ $EditBannerValues->whatsapp_number }}">

                        </div>
                        <div class="col-6">
                            <label class="form-label">Whatsapp Message</label>
                            <input type="number" name="whatsapp_message" class="form-control"value="{{ $EditBannerValues->whatsapp_message }}" >

                        </div>

                    </div>
                    <br>
                    <h6 style="text-decoration: underline;">Seo Tag</h6>
                    <div class="row">

                        <div class="col-6">
                            <label class="form-label"> Meta Page Title</label>
                            <input type="text" name="pageTitle" class="form-control" value="{{ $EditBannerValues->pageTitle }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label"> Meta Description</label>
                            <textarea class="form-control" name="metaDescription" cols="30" rows="4">{{ $EditBannerValues->metaDescription }}</textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Meta Keywords</label>
                            <input type="text" name="metaKeywords" class="form-control" value="{{ $EditBannerValues->metaKeywords }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Meta Author</label>
                            <input type="text" name="metaAuthor" class="form-control" value="{{ $EditBannerValues->metaAuthor }}">
                        </div>
                    </div>

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="window.location='{{ route('banner.index') }}'" data-bs-dismiss="modal">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </button>
                <button type="submit" class="btn btn-primary">update</button>
            </div>
        </form>
    </div>

</body>

@endsection