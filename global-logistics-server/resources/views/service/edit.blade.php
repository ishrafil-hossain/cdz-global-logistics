@extends('layouts.app')
@section('content')


    <body>

        <div class="text-center">
            <h4 class="mt-2 mb-2">Update Services</h4>
            <!-- message -->
            @if (session()->has('message'))
                <p class="alert alert-success text-center mt-4">{{ session()->get('message') }}</p>
            @elseif(session()->has('error'))
                <p class="alert alert-danger text-center mt-4">{{ session()->get('error') }}</p>
            @endif
            <!-- end-message -->

        </div>



        <div class="container">
            <form action="{{ route('service.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="text" name="service_id" hidden value="{{ $EditServiceValues->id }}">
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
                                <label class="form-label">Service Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="title" placeholder="AIR FREIGHT"
                                    value="{{ $EditServiceValues->title }}" required>
                            </div>

                            <div class="col-6">
                                <label class="form-label">Main Title<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="main_title"
                                    value="{{ $EditServiceValues->main_title }}" required>
                            </div>
                        </div>

                      
                        <div class="row">


                            <div class="col-6">
                                <label class="form-label">Hover Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="hover_description" cols="30" rows="4" required>{{ $EditServiceValues->hover_description }}</textarea>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Sub Title<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="sub_title"
                                    value="{{ $EditServiceValues->sub_title }}" required>

                            </div>
                        </div>
                        <div class="row">

                            <div class="col-6">
                                <label class="form-label">Short Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="short_description" cols="30" rows="4" required>{{ $EditServiceValues->short_description }}</textarea>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Image <span class="text-danger">*</span></label>
                                <input type="file" name="image" class="form-control"
                                    value="{{ $EditServiceValues->image }}">
                                <img width="105px" height="55px" id="showImage"
                                    src="{{ asset('images/service_image') }}/{{ $EditServiceValues->image }}"
                                    alt="image">

                            </div>
                        </div>
                        <div class="row">


                            <div class="col-6">
                                <label class="form-label">Icon <span class="text-danger">*</span></label>
                                <input type="file" name="icon" class="form-control"
                                    value="{{ $EditServiceValues->icon }}" value="{{ $EditServiceValues->icon }}">
                                <img width="105px" height="55px" id="showImage"
                                    src="{{ asset('images/icon') }}/{{ $EditServiceValues->icon }}" alt="icon">

                            </div>

                            <div class="col-6">
                                <label class="form-label">Banner <span class="text-danger">*</span></label>
                                <input type="file" name="banner" class="form-control"
                                    value="{{ $EditServiceValues->sub_title }}">
                                <img width="105px" height="55px" id="showImage"
                                    src="{{ asset('images/service_banner') }}/{{ $EditServiceValues->banner }}"
                                    alt="banner">

                            </div>
                        </div>

                        <div class="row">


                            <div class="col-12">
                                <label class="form-label">Service List Title<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="service_list_title"
                                    value="{{ $EditServiceValues->service_list_title }}" required>

                            </div>
                        </div>

                        <br>
                        <h6 style="text-decoration: underline;">Seo Tag</h6>
                        <div class="row">
                            <div class="col-6">
                                <label class="form-label"> Meta Page Title</label>
                                <input type="text" name="pageTitle" class="form-control"
                                    value="{{ $EditServiceValues->pageTitle }}">
                            </div>

                            <div class="col-6">
                                <label class="form-label"> Meta Description</label>
                                <textarea class="form-control" name="metaDescription" cols="30" rows="4">{{ $EditServiceValues->metaDescription }} </textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <label class="form-label">Meta Keywords</label>
                                <input type="text" name="metaKeywords" class="form-control"
                                    value="{{ $EditServiceValues->metaKeywords }}">
                            </div>

                            <div class="col-6">
                                <label class="form-label">Service End-Point</label>
                                <input type="text" name="metaAuthor" class="form-control"
                                    value="{{ $EditServiceValues->metaAuthor }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        onclick="window.location='{{ route('service.index') }}'" data-bs-dismiss="modal">
                        <i class="fa-solid fa-arrow-left"></i> Back
                    </button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>

    </body>


@endsection
