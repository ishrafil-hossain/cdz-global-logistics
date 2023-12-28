@extends('layouts.app')
@section('content')

    </head>

    <body>
        <div class="text-center">
            <h4 class="mt-2 mb-2"> Resource and Sharing</h4>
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
                <span>
                </span>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Customer">Add
                    Resource</button>
                <!-- Modal -->
                <div class="modal fade" id="Customer" tabindex="-1" aria-labelledby="CustomerLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">

                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <!-- add form -->
                            <form action="{{ route('resource.store') }}" method="POST" enctype="multipart/form-data">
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


                                            <div class="col-6">
                                                <label class="form-label">Title<span class="text-danger">*</span></label>
                                                <input type="text" name="title" class="form-control" required>

                                            </div>
                                            <div class="col-6">
                                                <label class="form-label">Sub Title<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="sub_title" class="form-control" required>

                                            </div>

                                        </div>
                                        <div class="row">


                                            <div class="col-12">
                                                <label class="form-label">Resource Banner<span
                                                        class="text-danger">*</span></label>
                                                <input type="file" name="banner" class="form-control" required>
                                            </div>

                                        </div>
                                        <br>

                                        <div class="row">
                                            <div class="col-12">
                                                <label class="form-label"> Profile Title<span class="text-danger">*</span></label>
                                                <input type="text" name="company_profile_title" class="form-control" required>

                                            </div>


                                            <div class="col-6">

                                                <label class="form-label"> Profile Description<span class="text-danger">*</span></label>
                                                <textarea class="form-control" name="company_profile_description" cols="30" rows="4"></textarea>

                                            </div>
                                            <div class="col-6">

                                                <label class="form-label">Company Profile Pdf<span class="text-danger">*</span></label>
                                                <input type="file" name="company_profile_pdf" class="form-control">

                                            </div>
                                        </div>
                                        <br>

                                        <div class="row">

                                            <div class="col-12">
                                                <label class="form-label"> Brochure Title<span class="text-danger">*</span></label>
                                                <input type="text" name="company_brochure_title" class="form-control" required>

                                            </div>



                                            <div class="col-6">


                                                <label class="form-label"> Brochure Description<span class="text-danger">*</span></label>
                                                <textarea class="form-control" name="company_brochure_description" cols="30" rows="4"></textarea>

                                            </div>
                                            <div class="col-6">

                                                <label class="form-label">Company Brochure pdf<span class="text-danger">*</span></label>
                                                <input type="file" name="company_brochure_pdf" class="form-control">

                                            </div>
                                        </div>

                                        <div class="my-3"></div>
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
            <!-- table -->
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr class="text-capitalize">
                            <th>SL</th>
                            <th>Title</th>
                            <th>Sub_title</th>
                            <th>Banner</th>
                            <th>Profile title</th>
                            <th>Company Profile Pdf</th>
                            <th> Brochure title</th>
                            <th>Company Brochure pdf</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    @forelse ($resourceData as $key => $resource )
                        <tr>
                            <td>{{ $key + 1 }}</td>

                            <td>{{ $resource->title }}</td>
                            <td>{{ $resource->sub_title }}</td>

                            <td>
                                <img src="{{ asset('storage/images/ResourceBanner/' . $resource->banner) }}" alt="Icon"
                                     style="width: 90px; height: 50px;">
                            </td>
                            <td>{{ $resource->company_profile_title }}</td>
                            <td>
                                <a href="{{ asset('storage/pdf/profilepdf/' . $resource->company_profile_pdf) }}" download class="btn btn-group btn-success"><i class="fa-solid fa-download"></i></a>

                            </td>
                            <td>{{ $resource->company_brochure_title }}</td>
                            <td>
                                <a href="{{ asset('storage/pdf/brochurepdf/' . $resource->company_brochure_pdf) }}" download class="btn btn-group btn-success"><i class="fa-solid fa-download"></i></a>

                            </td>

                            <td class="d-flex">
                                <a class="btn btn-primary me-1"
                                   href="{{ route('resource.edit', encrypt($resource->id)) }}"
                                   style="font-size: 13px; width: 40px; display: inline-block; text-align: center;">
                                    <i class="fa fa-edit" aria-hidden="true"></i>
                                </a>
                                <form action="{{ route('resource.delete') }}" method="POST"
                                      onsubmit="return confirm('Are you sure?')"
                                      style="display: inline-block; width: 40px; text-align: center;">
                                    @method('DELETE')
                                    @csrf
                                    <input type="hidden" name="resource_delete_id"
                                           value="{{ $resource->id }}">
                                    <button class="btn btn-danger btn-sm" style="width: 40px;"><i
                                            class="fas fa-trash"></i></button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-danger">No data available</td>
                        </tr>
                    @endforelse

                </table>
            </div>
        </div>



    @endsection
