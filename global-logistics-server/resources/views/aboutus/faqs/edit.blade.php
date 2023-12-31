@extends('layouts.app')
@section('content')


<body>


<div class="text-center">
    <h4 class="mt-2 mb-2">Update Faqs</h4>
    <!-- message -->
    @if(session()->has('message'))
        <p class="alert alert-success text-center mt-4">{{ session()->get('message') }}</p>
    @elseif(session()->has('error'))
        <p class="alert alert-danger text-center mt-4">{{ session()->get('error') }}</p>
@endif
<!-- end-message -->

</div>


<div class="container">
    <form action="{{route('faqs.update')}}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="text" name="faqs_update_id" hidden value="{{ $EditfaqseValues->id }}">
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
                        <input type="text" name="title" class="form-control" placeholder="About US" required value="{{ $EditfaqseValues->title }}">

                    </div>

                    <div class="col-6">
                        <label class="form-label">Sub Title<span class="text-danger">*</span></label>
                        <input type="text" name="sub_title" class="form-control" placeholder="About US" required value="{{ $EditfaqseValues->sub_title }}">

                    </div>
                </div>
                <div class="row">

                    <div class="col-12">
                        <label class="form-label">RequestQuote Banner<span class="text-danger">*</span></label>
                        <input type="file" name="banner" class="form-control" value="{{ $EditfaqseValues->banner }}">
                        <img width="105px" height="55px" id="showImage" src="{{asset('storage/images/faqsBanner')}}/{{ $EditfaqseValues->banner }}" alt="image">

                    </div>

                </div>

                <br>

        
                <br>



            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="window.location='{{ route('faqs.index') }}'" data-bs-dismiss="modal">
                <i class="fa-solid fa-arrow-left"></i> Back
            </button>
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>





</body>

</html>
@endsection
