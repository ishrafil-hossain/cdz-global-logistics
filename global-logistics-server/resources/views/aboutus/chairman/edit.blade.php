@extends('layouts.app')
@section('content')


<body>


    <div class="text-center">
        <h4 class="mt-2 mb-2">Update Chairman Message</h4>
        <!-- message -->
        @if(session()->has('message'))
        <p class="alert alert-success text-center mt-4">{{ session()->get('message') }}</p>
        @elseif(session()->has('error'))
        <p class="alert alert-danger text-center mt-4">{{ session()->get('error') }}</p>
        @endif
        <!-- end-message -->

    </div>


    <div class="container">
        <form action="{{route('chairman.update')}}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="text" name="chairman_update_id" hidden value="{{ $EditChairman->id }}">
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
                            <label class="form-label">Chairman Name<span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Md sabbir" required value="{{ $EditChairman->name }}">

                        </div>

                        <div class="col-6">
                            <label class="form-label">Chairman Designation<span class="text-danger">*</span></label>
                            <input type="text" name="designation" class="form-control" placeholder="Managing director" required value="{{ $EditChairman->designation }}">
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-6">
                            <label class="form-label">Chairman Image<span class="text-danger">*</span></label>
                            <input type="file" name="image" class="form-control"  value="{{ $EditChairman->image }}">
                            <img width="105px" height="55px" id="showImage" src="{{asset('storage/images/chairman/')}}/{{ $EditChairman->image }}" alt="image">


                        </div>

                        <div class="col-6">
                            <label class="form-label">Chairman Message<span class="text-danger">*</span></label>
                            <textarea class="form-control" name="message" cols="30" rows="4">{{ $EditChairman->message }}</textarea>

                        </div>


                    </div>

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="window.location='{{ route('chairman.index') }}'" data-bs-dismiss="modal">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>





</body>


@endsection
