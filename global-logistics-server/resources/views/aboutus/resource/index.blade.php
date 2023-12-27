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
                                                <input type="file" name="resource_banner" class="form-control" required>
                                            </div>

                                        </div>
                                        <br>

                                        <div class="row">

                                            <div class="col-6">

                                                <label class="form-label">Company Profile Pdf</label>
                                                <input type="file" name="company_profile_pdf" class="form-control">

                                            </div>
                                            <div class="col-6">

                                                <label class="form-label"> Profile Description</label>
                                                <textarea class="form-control" name="company_profile_description" cols="30" rows="4"></textarea>


                                            </div>
                                        </div>
                                        <br>

                                        <div class="row">

                                            <div class="col-6">

                                                <label class="form-label">Company Brochure pdf</label>
                                                <input type="file" name="company_brochure_pdf" class="form-control">

                                            </div>
                                            <div class="col-6">

                                                <label class="form-label"> Brochure Ddescription</label>
                                                <textarea class="form-control" name="company_brochure_description" cols="30" rows="4"></textarea>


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
                            <th>Resource Banner</th>
                            <th>Company Profile Pdf</th>
                            <th>Profile Description</th>
                            <th>Company Brochure pdf</th>
                            <th> Brochure Ddescription</th>
                            <th>Action</th>
                        </tr>
                    </thead>





                </table>
            </div>
        </div>



    @endsection
