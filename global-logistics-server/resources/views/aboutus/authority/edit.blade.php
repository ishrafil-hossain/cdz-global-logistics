@extends('layouts.app')
@section('content')


<body>


    <div class="text-center">
        <h4 class="mt-2 mb-2">Update Authority Message</h4>
        <!-- message -->
        @if(session()->has('message'))
        <p class="alert alert-success text-center mt-4">{{ session()->get('message') }}</p>
        @elseif(session()->has('error'))
        <p class="alert alert-danger text-center mt-4">{{ session()->get('error') }}</p>
        @endif
        <!-- end-message -->

    </div>


    <div class="container">
        <form action="{{route('authority.update')}}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="text" name="authority_update_id" hidden value="{{ $EditAuthority->id }}">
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
                            <label class="form-label">Director Name<span class="text-danger">*</span></label>
                            <input type="text" name="director_name" class="form-control" placeholder="Md sabbir" required value="{{ $EditAuthority->director_name }}">

                        </div>

                        <div class="col-6">
                            <label class="form-label">Director Designation<span class="text-danger">*</span></label>
                            <input type="text" name="director_designation" class="form-control" placeholder="Managing director" required value="{{ $EditAuthority->director_designation }}">
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-6">
                            <label class="form-label">Director Image<span class="text-danger">*</span></label>
                            <input type="file" name="director_image" class="form-control"  value="{{ $EditAuthority->director_image }}">
                            <img width="105px" height="55px" id="showImage" src="{{asset('storage/images/authority')}}/{{ $EditAuthority->director_image }}" alt="image">


                        </div>

                        <div class="col-6">
                            <label class="form-label">Director Message<span class="text-danger">*</span></label>
                            <textarea class="form-control" name="director_message" cols="30" rows="4">{{ $EditAuthority->director_message }}</textarea>

                        </div>


                    </div>

                    <div class="row">

                        <div class="col-6">
                            <label class="form-label">Chairmain Name<span class="text-danger">*</span></label>
                            <input type="text" name="chairmain_name" class="form-control" placeholder="Md sabbir" required value="{{ $EditAuthority->chairmain_name }}">

                        </div>

                        <div class="col-6">
                            <label class="form-label">Chairmain Designation<span class="text-danger">*</span></label>
                            <input type="text" name="chairman_designation" class="form-control" placeholder="CEO & MD" required value="{{ $EditAuthority->chairman_designation }}">
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-6">
                            <label class="form-label">Chairmain Image<span class="text-danger">*</span></label>
                            <input type="file" name="chairman_image" class="form-control"  value="{{ $EditAuthority->chairman_image }}">
                            <img width="105px" height="55px" id="showImage" src="{{asset('storage/images/authority')}}/{{ $EditAuthority->chairman_image }}" alt="image">


                        </div>

                        <div class="col-6">
                            <label class="form-label">Chairmain Message<span class="text-danger">*</span></label>

                            <textarea class="form-control" name="chairman_message" cols="30" rows="4">{{ $EditAuthority->chairman_message }}</textarea>

                        </div>


                    </div>

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="window.location='{{ route('authority.index') }}'" data-bs-dismiss="modal">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>





</body>


@endsection