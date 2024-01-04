@extends('layouts.app')

@section('content')

<body>
    <div class="text-center">
        <h4 class="mt-2 mb-2">Update Chattogram Office</h4>

        <!-- Message -->
        @if (session()->has('message'))
            <p class="alert alert-success text-center mt-4">{{ session()->get('message') }}</p>
        @elseif(session()->has('error'))
            <p class="alert alert-danger text-center mt-4">{{ session()->get('error') }}</p>
        @endif
        <!-- End Message -->
    </div>

    <div class="container">
        <form action="{{ route('chattogram.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="chattogram_update_id" value="{{ $EditChattogramOfficeValues->id }}">
            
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
                            <textarea class="form-control" name="location" cols="30" rows="4" placeholder="Office Location" required> {{ $EditChattogramOfficeValues->location }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address<span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="info@cdzlogistic.com" required value="{{ $EditChattogramOfficeValues->email }}">
                        </div>
                        
                    </div>
                    <div class="row">
                       

                        <div class="col-6">
                            <label class="form-label">Telephone Number 1</label>
                            <input type="text" name="phone" class="form-control" placeholder="+880-2-981100" value="{{ $EditChattogramOfficeValues->phone }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Telephone Number 2</label>
                            <input type="text" name="phone_two" class="form-control" placeholder="+880-2-981100" value="{{ $EditChattogramOfficeValues->phone_two }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Mobile 1</label>
                            <input type="text" name="movile_one" class="form-control" placeholder="+880 1987654344" value="{{ $EditChattogramOfficeValues->movile_one }}">
                        </div>

                        <div class="col-6">
                            <label class="form-label">Mobile 2</label>
                            <input type="text" name="movile_two" class="form-control" placeholder="+880 124574877" value="{{ $EditChattogramOfficeValues->movile_two }}">
                        </div>
                    </div>

                 

                    <br>
                    <h6 style="text-decoration: underline;">Seo Tag</h6>

                    <div class="row">
                        <div class="col-6">
                            <label class="form-label"> Meta Page Title</label>
                            <input type="text" name="pageTitle" class="form-control" value="{{ $EditChattogramOfficeValues->pageTitle }}">
                        </div>

                        <div class="col-6">
                            <label class="form-label"> Meta Description</label>
                            <textarea class="form-control" name="metaDescription" cols="30" rows="4">{{ $EditChattogramOfficeValues->metaDescription }}</textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Meta Keywords</label>
                            <input type="text" name="metaKeywords" class="form-control" value="{{ $EditChattogramOfficeValues->metaKeywords }}">
                        </div>

                        <div class="col-6">
                            <label class="form-label">Meta Author</label>
                            <input type="text" name="metaAuthor" class="form-control" value="{{ $EditChattogramOfficeValues->metaAuthor }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                    onclick="window.location='{{ route('chattogram.index') }}'" data-bs-dismiss="modal">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</body>

@endsection
