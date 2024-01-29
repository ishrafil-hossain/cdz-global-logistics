@extends('layouts.app')
@section('content')

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">


        <meta name="description" content="{{ isset($ActivitieslData[0]) ? $ActivitieslData[0]['metaDescription'] : '' }}">`
        <meta name="keywords" content="{{ isset($ActivitieslData[0]) ? $ActivitieslData[0]['metaKeywords'] : '' }}">
        <meta name="author" content="{{ isset($ActivitieslData[0]) ? $ActivitieslData[0]['metaAuthor'] : '' }}">
        <meta name="title" content="{{ isset($ActivitieslData[0]) ? $ActivitieslData[0]['pageTitle'] : '' }}">


    </head>

    <body>
        <div class="text-center">
            <h4 class="mt-2 mb-2">Excellence at CDZ</h4>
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
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Activities">Add
                    Excellence</button>
                <!-- Modal -->
                <div class="modal fade" id="Activities" tabindex="-1" aria-labelledby="ActivitiesLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <!-- add form -->
                            <form action="{{ route('excellence.store') }}" method="POST" enctype="multipart/form-data">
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
                                                <label class="form-label">Title<span class="text-danger">*</span></label>
                                                <input type="text" name="title" class="form-control" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Banner<span class="text-danger">*</span></label>
                                                <input type="file" name="banner" class="form-control" required>
                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">Banner Title<span class="text-danger">*</span></label>
                                                <input type="text" name="banner_title" class="form-control" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Top Image<span class="text-danger">*</span></label>
                                                <input type="file" name="top_image" class="form-control" required>
                                            </div>

                                        </div>

                                        <div class="row">

                                            <div class="col-12">
                                                <label class="form-label">Main Title<span class="text-danger">*</span></label>
                                                <input type="text" name="main_title" class="form-control"  required>
                    
                                            </div>
                    
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">Info One<span class="text-danger">*</span></label>
                                                <input type="text" name="info_one" class="form-control" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Info Two<span class="text-danger">*</span></label>
                                                <input type="text" name="info_two" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">Info Three<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="info_three" class="form-control" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Info Four<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="info_four" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">Info Five<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="info_five" class="form-control" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Info Six</label>
                                                <input type="text" name="info_six" class="form-control">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">Info seven</label>
                                                <input type="text" name="info_seven" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Info Eight</label>
                                                <input type="text" name="info_eight" class="form-control">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">Info Nine</label>
                                                <input type="text" name="info_nine" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Info Ten</label>
                                                <input type="text" name="info_ten" class="form-control">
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
                                                <label class="form-label">Meta Author</label>
                                                <input type="text" name="metaAuthor" class="form-control">
                                            </div>
                                        </div>
                                        <div class="my-3"></div>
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
                <div class="table-responsive">
                    <table id="datatablesSimple" class="table table-bordered table-striped">
                        <thead>
                            <tr class="text-capitalize">
                                <th>SL</th>
                                <th>Title</th>
                                <th>Banner</th>
                                <th>Banner Title</th>
                          
                                <th>Top Image</th>
                                <th>Main Title</th>
                                <th>Info One</th>
                                <th>Info Two</th>
                                <th>Info Three</th>
                                <th>Info Four</th>
                                <th>Info Five</th>
                                <th>Info Six</th>
                                <th>Info Seven</th>
                      
                                <th>Meta Keywords</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($excellenceData as $key => $data)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $data->title }}</td>
                                    <td> <img src="{{ asset('images/excellenceBanner/' . $data->banner) }}" alt="banner"
                                            style="width: 90px; height: 50px;">
                                    </td>
                                    <td>{{ $data->banner_title }}</td>
                                    <td> <img src="{{ asset('images/excellenceTopimage/' . $data->top_image) }}" alt="top_image"
                                            style="width: 90px; height: 50px;">
                                    </td>
                                    <td>{{ $data->main_title }}</td>
                                    <td>{{ $data->info_one }}</td>
                                    <td>{{ $data->info_two }}</td>
                                    <td>{{ $data->info_three }}</td>
                                    <td>{{ $data->info_four }}</td>
                                    <td>{{ $data->info_five }}</td>
                                    <td>{{ $data->info_six }}</td>
                                    <td>{{ $data->info_seven }}</td>
                        
                                    <td>{{ $data->metaKeywords }}</td>
                                    <td class="d-flex">
                                        <a class="btn btn-primary me-1"
                                            href="{{ route('excellence.edit', encrypt($data->id)) }}"
                                            style="font-size: 13px; width: 40px; display: inline-block; text-align: center;">
                                            <i class="fa fa-edit" aria-hidden="true"></i>
                                        </a>
                                        <form action="{{ route('excellence.delete') }}" method="POST"
                                            onsubmit="return confirm('Are you sure?')"
                                            style="display: inline-block; width: 40px; text-align: center;">
                                            @method('DELETE')
                                            @csrf
                                            <input type="hidden" name="excellence_delete_id"
                                                value="{{ $data->id }}">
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
