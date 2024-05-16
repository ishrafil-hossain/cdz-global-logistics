@extends('layouts.app')
@section('content')

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <meta name="description" content="{{ isset($serviceData[0]) ? $serviceData[0]['metaDescription'] : '' }}">`
        <meta name="keywords" content="{{ isset($serviceData[0]) ? $serviceData[0]['metaKeywords'] : '' }}">
        <meta name="author" content="{{ isset($serviceData[0]) ? $serviceData[0]['metaAuthor'] : '' }}">
        <meta name="title" content="{{ isset($serviceData[0]) ? $serviceData[0]['pageTitle'] : '' }}">


    </head>

    <body>
        <div class="text-center">
            <h4 class="mt-2 mb-2">Blog List</h4>
            <!-- message -->
            @if (session()->has('message'))
                <p class="alert alert-success text-center mt-4">{{ session()->get('message') }}</p>
            @elseif(session()->has('error'))
                <p class="alert alert-danger text-center mt-4">{{ session()->get('error') }}</p>
            @endif
            <!-- end-message -->

        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between">
                <span></span>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Customer">Add
                    New</button>
                <!-- Modal -->
                <div class="modal fade" id="Customer" tabindex="-1" aria-labelledby="CustomerLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <!-- add form -->
                            <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data">

                                @csrf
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
                                        <div class="row py-3" style="background-color: #f0f0f0">
                                            <div class="col-md-6">
                                                <label class="form-label">Blog Title <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="title" placeholder=""
                                                    required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Image <span class="text-danger">*</span></label>
                                                <input type="file" name="image" class="form-control" required>
                                            </div>
                                        </div>


                                        <div>
                                            <div id="content-description-container">
                                                <div class="row mt-5 shadow p-3 mb-5  rounded section-group" style="background-color: #f0f0f0">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Section Title <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control mb-2 me-2" name="description_title[]" placeholder="Section Title" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Section Image <span class="text-danger">*</span></label>
                                                        <input type="file" class="form-control mb-2" name="description_image[]" required>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label">Section Description <span class="text-danger">*</span></label>
                                                        <textarea class="form-control mb-2" name="content_description[]" cols="30" rows="4" placeholder="Section content" required></textarea>
                                                        <button type="button" class="btn btn-link remove-section">
                                                            <i class="fas fa-trash" style="color: red;"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="button" id="addDescription" class="btn btn-primary btn-sm">+ Add Section</button>
                                        </div>
                                        <br>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


            {{-- <div class="card-body">
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table id="datatablesSimple" class="table table-bordered table-striped">
                        <thead>
                            <tr class="text-capitalize">
                                <th>SL</th>
                                <th>Blog Title</th>
                                <th>Image</th>
                                <th>Section Title</th>
                                <th>Section Image</th>
                                <th>Section Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($blogs as $index => $blog)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $blog->title }}</td>
                                    <td><img src="{{ asset($blog->image) }}" alt="Blog Image"
                                            style="width: 100px; height: auto;"></td>
                                    <td>
                                        @foreach ($blog->sections as $section)
                                            <p>{{ $section->description_title }}</p>
                                        @endforeach
                                    </td>
                                   
                                    <td>
                                        @foreach ($blog->sections as $section)
                                            <img src="{{ asset($section->description_image) }}" alt="Section Image"
                                                style="width: 100px; height: auto;">
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach ($blog->sections as $section)
                                            <p>{{ $section->content_description }}</p>
                                        @endforeach
                                    </td>


                                    <td class="d-flex">
                                        <a class="btn btn-primary me-1" href="{{ route('blogs.edit', $blog->id) }}"
                                            style="font-size: 13px; width: 40px; display: inline-block; text-align: center;">
                                            <i class="fa fa-edit" aria-hidden="true"></i>
                                        </a>
                                        <form action="{{ route('blogs.delete') }}" method="POST"
                                            onsubmit="return confirm('Are you sure?')"
                                            style="display: inline-block; width: 40px; text-align: center;">
                                            @method('DELETE')
                                            @csrf
                                            <input type="hidden" name="blog_delete_id" value="{{ $blog->id }}">
                                            <button class="btn btn-danger btn-sm" style="width: 40px;"><i
                                                    class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div> --}}

            <div>
                <div class="card-body">
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table id="datatablesSimple" class="table table-bordered table-striped">
                            <thead>
                                <tr class="text-capitalize">
                                    <th>SL</th>
                                    <th>Blog Title</th>
                                    <th>Image</th>
                                    <th>Section Title</th>
                                    <th>Section Image</th>
                                    <th>Section Description</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($blogs as $index => $blog)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $blog->title }}</td>
                                        <td><img src="{{ asset($blog->image) }}" alt="Blog Image" style="width: 100px; height: auto;"></td>
                                        <td>
                                            @foreach ($blog->sections as $section)
                                                <p>{{ $section->description_title }}</p>
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach ($blog->sections as $section)
                                                <img src="{{ asset($section->description_image) }}" alt="Section Image" style="width: 100px; height: auto; display:block">
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach ($blog->sections as $section)
                                                <p class="content-description" data-toggle="tooltip" data-placement="top" title="{{ $section->content_description }}">
                                                    {{ Str::limit($section->content_description, 100) }}
                                                </p>
                                            @endforeach
                                        </td>
                                        <td class="d-flex">
                                            <a class="btn btn-primary me-1" href="{{ route('blogs.edit', $blog->id) }}" style="font-size: 13px; width: 40px; display: inline-block; text-align: center;">
                                                <i class="fa fa-edit" aria-hidden="true"></i>
                                            </a>
                                            <form action="{{ route('blogs.delete') }}" method="POST" onsubmit="return confirm('Are you sure?')" style="display: inline-block; width: 40px; text-align: center;">
                                                @method('DELETE')
                                                @csrf
                                                <input type="hidden" name="blog_delete_id" value="{{ $blog->id }}">
                                                <button class="btn btn-danger btn-sm" style="width: 40px;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Add this CSS for truncation -->
                <style>
                    .content-description {
                        display: -webkit-box;
                        -webkit-line-clamp: 2; /* Number of lines to show */
                        -webkit-box-orient: vertical;
                        overflow: hidden;
                        text-overflow: ellipsis;
                    }
                </style>
                
                <!-- Add this script for Bootstrap tooltips -->
                <script>
                    $(document).ready(function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                </script>
            </div>
            

            {{-- <div class="card-body">
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table id="datatablesSimple" class="table table-bordered table-striped">
                        <thead>
                            <tr class="text-capitalize">
                                <th>SL</th>
                                <th>Blog Title</th>
                                <th>Blog Image</th>
                                <th>Section Title</th>
                                <th>Section Image</th>
                                <th>Section Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($blogs as $index => $blog)
                                @foreach ($blog->sections as $sectionIndex => $section)
                                    <tr>
                                        @if ($sectionIndex === 0)
                                            <td rowspan="{{ count($blog->sections) }}">{{ $index + 1 }}</td>
                                            <td rowspan="{{ count($blog->sections) }}">{{ $blog->title }}</td>
                                            <td rowspan="{{ count($blog->sections) }}"><img src="{{ asset($blog->image) }}" alt="Blog Image" style="width: 100px; height: auto;"></td>
                                        @endif
                                        <td>{{ $section->description_title }}</td>
                                        <td><img src="{{ asset($section->description_image) }}" alt="Section Image" style="width: 100px; height: auto;"></td>
                                        <td>{{ $section->content_description }}</td>
                                        @if ($sectionIndex === 0)
                                            <td rowspan="{{ count($blog->sections) }}" class="d-flex">
                                                <a class="btn btn-primary me-1" href="{{ route('blogs.edit', $blog->id) }}" style="font-size: 13px; width: 40px; display: inline-block; text-align: center;">
                                                    <i class="fa fa-edit" aria-hidden="true"></i>
                                                </a>
                                                <form action="{{ route('blogs.delete') }}" method="POST" onsubmit="return confirm('Are you sure?')" style="display: inline-block; width: 40px; text-align: center;">
                                                    @method('DELETE')
                                                    @csrf
                                                    <input type="hidden" name="blog_delete_id" value="{{ $blog->id }}">
                                                    <button class="btn btn-danger btn-sm" style="width: 40px;"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div> --}}
{{-- 
            <div class="card-body">
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table id="datatablesSimple" class="table table-bordered table-striped">
                        <thead>
                            <tr class="text-capitalize">
                                <th>SL</th>
                                <th>Blog Title</th>
                                <th>Blog Image</th>
                                <th>Section Title</th>
                                <th>Section Image</th>
                                <th>Section Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($blogs as $index => $blog)
                                @foreach ($blog->sections as $sectionIndex => $section)
                                    <tr style="border-bottom: 1px solid #dee2e6;">
                                        @if ($sectionIndex === 0)
                                            <td rowspan="{{ count($blog->sections) }}">{{ $index + 1 }}</td>
                                            <td rowspan="{{ count($blog->sections) }}">{{ $blog->title }}</td>
                                            <td rowspan="{{ count($blog->sections) }}"><img src="{{ asset($blog->image) }}" alt="Blog Image" style="width: 100px; height: auto;"></td>
                                        @endif
                                        <td>{{ $section->description_title }}</td>
                                        <td><img src="{{ asset($section->description_image) }}" alt="Section Image" style="width: 100px; height: auto;"></td>
                                        <td>{{ $section->content_description }}</td>
                                        @if ($sectionIndex === 0)
                                            <td rowspan="{{ count($blog->sections) }}" class="d-flex">
                                                <a class="btn btn-primary me-1" href="{{ route('blogs.edit', $blog->id) }}" style="font-size: 13px; width: 40px; display: inline-block; text-align: center;">
                                                    <i class="fa fa-edit" aria-hidden="true"></i>
                                                </a>
                                                <form action="{{ route('blogs.delete') }}" method="POST" onsubmit="return confirm('Are you sure?')" style="display: inline-block; width: 40px; text-align: center;">
                                                    @method('DELETE')
                                                    @csrf
                                                    <input type="hidden" name="blog_delete_id" value="{{ $blog->id }}">
                                                    <button class="btn btn-danger btn-sm" style="width: 40px;"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div> --}}
            
            {{-- <div class="card-body">
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table id="datatablesSimple" class="table table-bordered table-striped">
                        <thead>
                            <tr class="text-capitalize">
                                <th>SL</th>
                                <th>Blog Title</th>
                                <th>Blog Image</th>
                                <th>Section Title</th>
                                <th>Section Image</th>
                                <th>Section Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($blogs as $index => $blog)
                                @foreach ($blog->sections as $sectionIndex => $section)
                                    <tr style="border-bottom: 1px solid #dee2e6;">
                                        @if ($sectionIndex === 0)
                                            <td rowspan="{{ count($blog->sections) }}">{{ $index + 1 }}</td>
                                            <td rowspan="{{ count($blog->sections) }}">{{ $blog->title }}</td>
                                            <td rowspan="{{ count($blog->sections) }}"><img src="{{ asset($blog->image) }}" alt="Blog Image" style="width: 100px; height: auto;"></td>
                                        @endif
                                        <td>{{ $section->description_title }}</td>
                                        <td><img src="{{ asset($section->description_image) }}" alt="Section Image" style="width: 100px; height: auto;"></td>
                                        <td>
                                            <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detailsModal{{ $section->id }}">View description</button>
            
                                            <!-- Modal -->
                                            <div class="modal fade" id="detailsModal{{ $section->id }}" tabindex="-1" aria-labelledby="detailsModalLabel{{ $section->id }}" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="detailsModalLabel{{ $section->id }}">description</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>{{ $section->content_description }}</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        @if ($sectionIndex === 0)
                                            <td rowspan="{{ count($blog->sections) }}" class="d-flex">
                                                <a class="btn btn-primary me-1" href="{{ route('blogs.edit', $blog->id) }}" style="font-size: 13px; width: 40px; display: inline-block; text-align: center;">
                                                    <i class="fa fa-edit" aria-hidden="true"></i>
                                                </a>
                                                <form action="{{ route('blogs.delete') }}" method="POST" onsubmit="return confirm('Are you sure?')" style="display: inline-block; width: 40px; text-align: center;">
                                                    @method('DELETE')
                                                    @csrf
                                                    <input type="hidden" name="blog_delete_id" value="{{ $blog->id }}">
                                                    <button class="btn btn-danger btn-sm" style="width: 40px;"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div> --}}
            
       
            
            
            
            


        </div>


        <script>
            document.getElementById('addDescription').addEventListener('click', function() {
                var container = document.getElementById('content-description-container');
        
                var sectionGroup = document.createElement('div');
                sectionGroup.setAttribute('class', 'row mt-5 shadow p-3 mb-5 rounded section-group');
                sectionGroup.setAttribute('style', 'background-color: #f0f0f0;');

        
                var col1 = document.createElement('div');
                col1.setAttribute('class', 'col-md-6');
                var label1 = document.createElement('label');
                label1.setAttribute('class', 'form-label');
                label1.innerHTML = 'Section Title <span class="text-danger">*</span>';
                var newTextInput = document.createElement('input');
                newTextInput.setAttribute('type', 'text');
                newTextInput.setAttribute('class', 'form-control mb-2 me-2');
                newTextInput.setAttribute('name', 'description_title[]');
                newTextInput.setAttribute('placeholder', 'Section Title');
                newTextInput.required = true;
                col1.appendChild(label1);
                col1.appendChild(newTextInput);
        
                var col2 = document.createElement('div');
                col2.setAttribute('class', 'col-md-6');
                var label2 = document.createElement('label');
                label2.setAttribute('class', 'form-label');
                label2.innerHTML = 'Section Image <span class="text-danger">*</span>';
                var newFileInput = document.createElement('input');
                newFileInput.setAttribute('type', 'file');
                newFileInput.setAttribute('class', 'form-control mb-2');
                newFileInput.setAttribute('name', 'description_image[]');
                newFileInput.required = true;
                col2.appendChild(label2);
                col2.appendChild(newFileInput);
        
                var col3 = document.createElement('div');
                col3.setAttribute('class', 'col-12');
                var label3 = document.createElement('label');
                label3.setAttribute('class', 'form-label');
                label3.innerHTML = 'Section Description <span class="text-danger">*</span>';
                var newTextarea = document.createElement('textarea');
                newTextarea.setAttribute('class', 'form-control mb-2');
                newTextarea.setAttribute('name', 'content_description[]');
                newTextarea.setAttribute('cols', '30');
                newTextarea.setAttribute('rows', '4');
                newTextarea.setAttribute('placeholder', 'Section content');
                newTextarea.required = true;
        
                var removeButton = document.createElement('button');
                removeButton.setAttribute('type', 'button');
                removeButton.setAttribute('class', 'btn btn-link remove-section');
                var removeIcon = document.createElement('i');
                removeIcon.setAttribute('class', 'fas fa-trash');
                removeIcon.setAttribute('style', 'color: red;');
                removeButton.appendChild(removeIcon);
        
                col3.appendChild(label3);
                col3.appendChild(newTextarea);
                col3.appendChild(removeButton);
        
                sectionGroup.appendChild(col1);
                sectionGroup.appendChild(col2);
                sectionGroup.appendChild(col3);
                container.appendChild(sectionGroup);
            });
        
            document.addEventListener('click', function(e) {
                if (e.target && (e.target.classList.contains('remove-section') || e.target.closest('.remove-section'))) {
                    var sectionGroup = e.target.closest('.section-group');
                    var container = document.getElementById('content-description-container');
                    if (container.querySelectorAll('.section-group').length > 1) {
                        sectionGroup.remove();
                    } else {
                        alert("At least one section must remain.");
                    }
                }
            });
        </script>
        



    @endsection
