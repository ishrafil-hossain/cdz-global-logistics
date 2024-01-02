@extends('layouts.app')
@section('content')

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">


        <meta name="description" content="{{ isset($bannerData[0]) ? $bannerData[0]['metaDescription'] : '' }}">`
        <meta name="keywords" content="{{ isset($bannerData[0]) ? $bannerData[0]['metaKeywords'] : '' }}">
        <meta name="author" content="{{ isset($bannerData[0]) ? $bannerData[0]['metaAuthor'] : '' }}">
        <meta name="title" content="{{ isset($bannerData[0]) ? $bannerData[0]['pageTitle'] : '' }}">

    </head>

    <body>
        <div class="text-center">
            <h4 class="mt-2 mb-2"> Contact Page </h4>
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
                    Banner</button>
                <!-- Modal -->
                <div class="modal fade" id="Customer" tabindex="-1" aria-labelledby="CustomerLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="CustomerLabel">Banner Create</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <!-- add form -->
                            <form action="{{ route('banner.store') }}" method="POST" enctype="multipart/form-data">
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
                                                <label class="form-label">Banner<span class="text-danger">*</span></label>
                                                <input type="file" name="banner" class="form-control" required>
                                            </div>

                                        </div>


                                        <div class="row">


                                            <div class="col-6">
                                                <label class="form-label">Office Address<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="office_address" class="form-control" required>

                                            </div>
                                            <div class="col-6">
                                                <label class="form-label">Office Phone One<span
                                                        class="text-danger">*</span></label>
                                                <input type="number" name="office_phone_one" class="form-control" required>

                                            </div>

                                        </div>
                                        <div class="row">


                                            <div class="col-6">
                                                <label class="form-label">Office Phone Two<span
                                                        class="text-danger">*</span></label>
                                                <input type="number" name="office_phone_two" class="form-control" required>

                                            </div>
                                            <div class="col-6">
                                                <label class="form-label">Office Mail<span
                                                        class="text-danger">*</span></label>
                                                <input type="email" name="office_mail" class="form-control" required>

                                            </div>

                                        </div>
                                        <div class="row">


                                            <div class="col-6">
                                                <label class="form-label">Facebook Link</label>
                                                <input type="text" name="facebook" class="form-control">

                                            </div>
                                            <div class="col-6">
                                                <label class="form-label">Linkedin Link</label>
                                                <input type="text" name="linkedin" class="form-control">

                                            </div>

                                        </div>

                                        <div class="row">


                                            <div class="col-6">
                                                <label class="form-label">Whatsapp Number</label>
                                                <input type="number" name="whatsapp_number" class="form-control">

                                            </div>
                                            <div class="col-6">
                                                <label class="form-label">Whatsapp Message</label>
                                                <input type="number" name="whatsapp_message" class="form-control">

                                            </div>

                                        </div>
                                        <br>
                                        <h6 style="text-decoration: underline;">Seo Tag</h6>
                                        <div class="row">

                                            <div class="col-6">

                                                <label class="form-label"> Meta Page Title</label>
                                                <input type="text" name="pageTitle" class="form-control">

                                            </div>
                                            <div class="col-6">

                                                <label class="form-label"> Meta Description</label>
                                                <textarea class="form-control" name="metaDescription" cols="30" rows="4"></textarea>


                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-6">
                                                <label class="form-label">Meta Keywords</label>
                                                <input type="text" name="metaKeywords" class="form-control">

                                            </div>
                                            <div class="col-6">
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
                    <table id="datatablesSimple" class="table">
                        <thead>
                            <tr class="text-capitalize">
                                <th>SL</th>
                                <th>Title</th>
                                <th>Sub_title</th>
                                <th>Banner</th>
                                <th>Office Address</th>
                                <th>Office Mail</th>

                                <th> Phone One</th>
                                <th> Phone Two</th>
                                <th>Whatsapp Number</th>
                                <th>Whatsapp Message</th>
                                <th>Meta Description</th>
                                <th>Meta Keywords</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($bannerData as $key => $data)
                                <tr>
                                    <td>{{ $key + 1 }}</td>

                                    <td>{{ $data->title }}</td>
                                    <td>{{ $data->sub_title }}</td>
                                    <td>
                                        <img src="{{ asset('storage/images/contactBanner/' . $data->banner) }}"
                                            alt="Icon" style="width: 90px; height: 50px;">
                                    </td>
                                    <td>{{ $data->office_address }}</td>
                                    <td>{{ $data->office_mail }}</td>
                                    <td>{{ $data->office_phone_one }}</td>
                                    <td>{{ $data->office_phone_two }}</td>
                                    <td>{{ $data->whatsapp_number }}</td>
                                    <td>{{ $data->whatsapp_message }}</td>

                                    <td>{{ $data->metaDescription }}</td>
                                    <td>{{ $data->metaKeywords }}</td>


                                    <td class="d-flex">
                                        <a class="btn btn-primary me-1"
                                            href="{{ route('banner.edit', encrypt($data->id)) }}"
                                            style="font-size: 13px; width: 40px; display: inline-block; text-align: center;">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('banner.delete') }}" method="POST"
                                            onsubmit="return confirm('Are you sure?')"
                                            style="display: inline-block; width: 40px; text-align: center;">
                                            @method('DELETE')
                                            @csrf
                                            <input type="hidden" name="banner_delete_id" value="{{ $data->id }}">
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
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </body>


@endsection
