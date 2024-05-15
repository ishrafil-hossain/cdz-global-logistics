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
                    Blog</button>
                <!-- Modal -->
                <div class="modal fade" id="Customer" tabindex="-1" aria-labelledby="CustomerLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="CustomerLabel">Blog</h5>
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
                                        <div class="row">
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

                                        <div class="row">

                                            <div class="col-md-12">
                                                <label class="form-label">Single Section <span
                                                        class="text-danger">*</span></label>
                                                <div id="content-description-container">
                                                    <!-- Initial set of inputs -->
                                                    <div class="input-group mb-2">

                                                        <input type="text" class="form-control mb-2"
                                                            name="description_title[]" placeholder="Section Title" required>
                                                        <input type="file" class="form-control mb-2"
                                                            name="description_image[]" required>
                                                        <textarea class="form-control mb-2" name="content_description[]" cols="30" rows="4"
                                                            placeholder="Section content" required></textarea>
                                                    </div>
                                                </div>
                                                <!-- Plus button to add new set of inputs -->
                                                <button type="button" id="addDescription"
                                                    class="btn btn-primary btn-sm">+Add Section</button>
                                            </div>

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


            <div class="card-body">
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table id="datatablesSimple" class="table table-bordered table-striped">
                        <thead>
                            <tr class="text-capitalize">
                                <th>SL</th>
                                <th>Title</th>
                                <th>Image</th>
                                <th>Description Title</th>
                                <th>Description Image</th>
                                <th>Content Description</th>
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
                                        <a class="btn btn-primary me-1"
                                            href="{{ route('blogs.edit', $blog->id) }}"
                                            style="font-size: 13px; width: 40px; display: inline-block; text-align: center;">
                                            <i class="fa fa-edit" aria-hidden="true"></i>
                                        </a>
                                        <form action="{{ route('blogs.delete') }}" method="POST"
                                            onsubmit="return confirm('Are you sure?')"
                                            style="display: inline-block; width: 40px; text-align: center;">
                                            @method('DELETE')
                                            @csrf
                                            <input type="hidden" name="blog_delete_id"
                                                value="{{ $blog->id }}">
                                            <button class="btn btn-danger btn-sm" style="width: 40px;"><i
                                                    class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                              
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>


            </div>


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
