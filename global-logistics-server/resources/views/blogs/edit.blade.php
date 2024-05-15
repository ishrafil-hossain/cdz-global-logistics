@extends('layouts.app')

@section('content')

<body>
    <div class="text-center">
        <h4 class="mt-2 mb-2">Update blog</h4>

        <!-- Message -->
        @if (session()->has('message'))
            <p class="alert alert-success text-center mt-4">{{ session('message') }}</p>
        @elseif(session()->has('error'))
            <p class="alert alert-danger text-center mt-4">{{ session('error') }}</p>
        @endif
    </div>

    <div class="container">
        <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
         <!-- This directive is used to simulate a PUT request -->
            <input type="hidden" name="blog_update_id" hidden value="{{ $blog->id }}">
            

            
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
                            <label class="form-label">Blog Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" placeholder="" required value="{{ $blog->title }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Image <span class="text-danger">*</span></label>
                            <input type="file" name="image" class="form-control">
                        
                            @if ($blog->image && file_exists(public_path('images/blogs/' . $blog->image)))
                                <img width="105px" height="55px" id="showImage" src="{{ asset('images/blogs/' . $blog->image) }}" alt="Blog Image">
                            @else
                                <p>No image available</p>
                            @endif
                        </div>
                        
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">Sections <span class="text-danger">*</span></label>
                            <div id="content-description-container">
                                @foreach ($blog->sections as $section)
                                <div class="input-group mb-2">
                                    <input type="text" class="form-control mb-2" name="description_title[]" value="{{ $section->description_title }}" placeholder="Section Title">
                                    <input type="file" class="form-control mb-2" name="description_image[]" value="{{ $section->description_image }}">
                                    <img width="105px" height="55px" id="showImage" src="{{asset('images/blogs')}}/{{ $section->description_image }}" alt="image">
                                    <textarea class="form-control mb-2" name="content_description[]" cols="30" rows="4" placeholder="Section content">{{ $section->content_description }}</textarea>
                                </div>
                                @endforeach
                            </div>
                            <!-- Plus button to add new set of inputs -->
                            <button type="button" id="addDescription" class="btn btn-primary btn-sm">+Add Section</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="window.location='{{ route('chattogram.index') }}'" data-bs-dismiss="modal">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</body>

<script>
    document.getElementById('addDescription').addEventListener('click', function() {
        var container = document.getElementById('content-description-container');

        var inputGroup = document.createElement('div');
        inputGroup.setAttribute('class', 'input-group mb-2');

        var newTextInput = document.createElement('input');
        newTextInput.setAttribute('type', 'text');
        newTextInput.setAttribute('class', 'form-control mb-2');
        newTextInput.setAttribute('name', 'description_title[]');
        newTextInput.setAttribute('placeholder', 'Title');
        newTextInput.required = true;

        var newFileInput = document.createElement('input');
        newFileInput.setAttribute('type', 'file');
        newFileInput.setAttribute('class', 'form-control mb-2');
        newFileInput.setAttribute('name', 'description_image[]');
        newFileInput.required = true;

        var newTextarea = document.createElement('textarea');
        newTextarea.setAttribute('class', 'form-control mb-2');
        newTextarea.setAttribute('name', 'content_description[]');
        newTextarea.setAttribute('cols', '30');
        newTextarea.setAttribute('rows', '4');
        newTextarea.setAttribute('placeholder', 'Description');
        newTextarea.required = true;

        inputGroup.appendChild(newTextInput);
        inputGroup.appendChild(newFileInput);
        inputGroup.appendChild(newTextarea);

        container.appendChild(inputGroup);
    });
</script>

@endsection
