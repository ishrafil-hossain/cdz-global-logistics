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
            <h4 class="mt-2 mb-2">Services List</h4>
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
                    Service</button>
                <!-- Modal -->
                <div class="modal fade" id="Customer" tabindex="-1" aria-labelledby="CustomerLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="CustomerLabel">Add Services</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <!-- add form -->
                            <form action="{{ route('service.store') }}" method="POST" enctype="multipart/form-data">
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
                                                <label class="form-label">Service Name <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="title"
                                                    placeholder="AIR FREIGHT" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Icon <span class="text-danger">*</span></label>
                                                <input type="file" name="icon" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">Image <span class="text-danger">*</span></label>
                                                <input type="file" name="image" class="form-control" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Sub Title<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="sub_title" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">Short Description <span
                                                        class="text-danger">*</span></label>
                                                <textarea class="form-control" name="short_description" cols="30" rows="4" required></textarea>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Hover Description <span
                                                        class="text-danger">*</span></label>
                                                <textarea class="form-control" name="hover_description" cols="30" rows="4" required></textarea>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">Main Title<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="main_title" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Banner <span class="text-danger">*</span></label>
                                                <input type="file" name="banner" class="form-control" required>
                                            </div>
                                        </div>

                                        <div class="row">

                                            <div class="col-md-12">
                                                <label class="form-label">Service List Title<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="service_list_title"
                                                    placeholder="Service Includes" required>
                                            </div>
                                        </div>
                                        <br>
                                        <h6 style="text-decoration: underline;">Seo Tag</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label"> Meta Page Title</label>
                                                <input type="text" name="pageTitle" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label"> Meta Description</label>
                                                <textarea class="form-control" name="metaDescription" cols="30" rows="4"></textarea>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">Meta Keywords</label>
                                                <input type="text" name="metaKeywords" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Service End-Point</label>
                                                <input type="text" name="metaAuthor" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- table -->
            <div class="card-body">
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table id="datatablesSimple" class="table table-bordered table-striped">
                        <thead>
                            <tr class="text-capitalize">
                                <th>SL</th>
                                <th>Service Name</th>
                                <th>Sub Title</th>
                                <th>Short Description</th>
                                <th>Hover Description</th>
                                <th>Main Title</th>
                                <th>Service List Title</th>
                                <th>Icon</th>
                                <th>Image</th>
                                <th>Banner</th>
                                <th>Meta Keywords</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($serviceData as $key => $data)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $data->title }}</td>
                                    <td>{{ $data->sub_title }}</td>
                                    <td>{{ $data->short_description }}</td>
                                    <td>{{ $data->hover_description }}</td>
                                    <td>{{ $data->main_title }}</td>
                                    <td>{{ $data->service_list_title}}</td>
                                    <td>
                                        <img src="{{ asset('images/icon/' . $data->icon) }}" alt="Icon"
                                            style="width: 90px; height: 50px;">
                                    </td>
                                    <td>
                                        <img src="{{ asset('images/service_image/' . $data->image) }}" alt="Icon"
                                            style="width: 90px; height: 50px;">
                                    </td>
                                    <td>
                                        <img src="{{ asset('images/service_banner/' . $data->banner) }}" alt="Icon"
                                            style="width: 90px; height: 50px;">
                                    </td>
                                    <td>{{ $data->metaKeywords }}</td>
                                    <td class="d-flex">
                                        <a class="btn btn-primary me-1"
                                            href="{{ route('service.edit', encrypt($data->id)) }}"
                                            style="font-size: 13px; width: 40px; display: inline-block; text-align: center;">
                                            <i class="fa fa-edit" aria-hidden="true"></i>
                                        </a>
                                        <form action="{{ route('services.delete') }}" method="POST"
                                            onsubmit="return confirm('Are you sure?')"
                                            style="display: inline-block; width: 40px; text-align: center;">
                                            @method('DELETE')
                                            @csrf
                                            <input type="hidden" name="service_data_id" value="{{ $data->id }}">
                                            <button class="btn btn-danger btn-sm" style="width: 40px;"><i
                                                    class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center text-danger">No data available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>








    @endsection
