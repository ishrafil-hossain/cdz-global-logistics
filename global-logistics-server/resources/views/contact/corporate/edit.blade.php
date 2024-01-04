@extends('layouts.app')

@section('content')
    <div class="text-center">
        <h4 class="mt-2 mb-2">Update Corporate Office</h4>

        <!-- Message -->
        @if(session()->has('message'))
            <p class="alert alert-success text-center mt-4">{{ session()->get('message') }}</p>
        @elseif(session()->has('error'))
            <p class="alert alert-danger text-center mt-4">{{ session()->get('error') }}</p>
        @endif
        <!-- End Message -->
    </div>

    <div class="container">
        <form action="{{ route('corporate.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="corporate_update_id" value="{{ $EditCorporateOfficeValues->id }}">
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

                        <div class="col-md-6">
                            <label class="form-label">Office Address<span class="text-danger">*</span></label>
                            <textarea class="form-control" name="location" cols="30" rows="4" placeholder="Office Location" required> {{ $EditCorporateOfficeValues->location }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address<span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="info@cdzlogistic.com" required value="{{ $EditCorporateOfficeValues->email }}">
                        </div>
                        
                    </div>
                    <div class="row">
                       

                        <div class="col-6">
                            <label class="form-label">Telephone Number<span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" placeholder="+880-2-981100" value="{{ $EditCorporateOfficeValues->phone }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Telephone Number 2</label>
                            <input type="text" name="phone_two" class="form-control" placeholder="+880-2-981100" value="{{ $EditCorporateOfficeValues->phone_two }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Mobile 1<span class="text-danger">*</span></label>
                            <input type="text" name="movile_one" class="form-control" placeholder="+880 1987654344" value="{{ $EditCorporateOfficeValues->movile_one }}" required>
                        </div>

                        <div class="col-6">
                            <label class="form-label">Mobile 2</label>
                            <input type="text" name="movile_two" class="form-control" placeholder="+880 124574877" value="{{ $EditCorporateOfficeValues->movile_two }}">
                        </div>
                    </div>

                 

                    <br>
                    <h6 style="text-decoration: underline;">Seo Tag</h6>

                    <div class="row">
                        <div class="col-6">
                            <label class="form-label"> Meta Page Title</label>
                            <input type="text" name="pageTitle" class="form-control" value="{{ $EditCorporateOfficeValues->pageTitle }}">
                        </div>

                        <div class="col-6">
                            <label class="form-label"> Meta Description</label>
                            <textarea class="form-control" name="metaDescription" cols="30" rows="4">{{ $EditCorporateOfficeValues->metaDescription }}</textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Meta Keywords</label>
                            <input type="text" name="metaKeywords" class="form-control" value="{{ $EditCorporateOfficeValues->metaKeywords }}">
                        </div>

                        <div class="col-6">
                            <label class="form-label">Meta Author</label>
                            <input type="text" name="metaAuthor" class="form-control" value="{{ $EditCorporateOfficeValues->metaAuthor }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="window.location='{{ route('corporate.index') }}'" data-bs-dismiss="modal">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@endsection
