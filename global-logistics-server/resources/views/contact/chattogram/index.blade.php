@extends('layouts.app')
@section('content')

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">


        <meta name="description" content="{{ isset($allchattagramData[0]) ? $allchattagramData[0]['metaDescription'] : '' }}">
        `
        <meta name="keywords" content="{{ isset($allchattagramData[0]) ? $allchattagramData[0]['metaKeywords'] : '' }}">
        <meta name="author" content="{{ isset($allchattagramData[0]) ? $allchattagramData[0]['metaAuthor'] : '' }}">
        <meta name="title" content="{{ isset($allchattagramData[0]) ? $allchattagramData[0]['pageTitle'] : '' }}">

    </head>

    <body>
        <div class="text-center">
            <h4 class="mt-2 mb-2">Chattogram Address</h4>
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
                    Chattogram Address</button>
                <!-- Modal -->
                <div class="modal fade" id="Customer" tabindex="-1" aria-labelledby="CustomerLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <!-- add form -->
                            <form action="{{ route('chattogram.store') }}" method="POST" enctype="multipart/form-data">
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
                                                <label class="form-label">Email Address<span
                                                        class="text-danger">*</span></label>
                                                <input type="email" name="email" class="form-control"
                                                    placeholder="info@cdzlogistic.com" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Office Address<span
                                                        class="text-danger">*</span></label>
                                                <textarea class="form-control" name="location" cols="30" rows="4" placeholder="Office Location" required></textarea>
                                            </div>
                                        </div>
                                        <div class="row">

                                            <div class="col-md-6">
                                                <label class="form-label">Telephone Number 1</label>
                                                <input type="text" name="phone" class="form-control"
                                                    placeholder="+880-2-981100">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Telephone Number 2</label>
                                                <input type="text" name="phone_two" class="form-control"
                                                    placeholder="+880-2-981100">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">Mobile 1</label>
                                                <input type="text" name="movile_one" class="form-control"
                                                    placeholder="+880 1987654344">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Mobile 2</label>
                                                <input type="text" name="movile_two" class="form-control"
                                                    placeholder="+880 124574877">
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
                                <th>Office Location</th>
                                <th>Telephone One</th>
                                <th>Telephone Two</th>
                                <th>Mobile One</th>
                                <th>Mobile Two</th>
                                <th>Email</th>
                                <th>Page Title</th>
                                <th>Meta Description</th>
                                <th>Meta Keywords</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($allchattagramData as $key => $data)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $data->location }}</td>
                                    <td>{{ $data->phone }}</td>
                                    <td>{{ $data->phone_two }}</td>
                                    <td>{{ $data->movile_one }}</td>
                                    <td>{{ $data->movile_two }}</td>
                                    <td>{{ $data->email }}</td>
                                    <td>{{ $data->pageTitle }}</td>
                                    <td>{{ $data->metaDescription }}</td>
                                    <td>{{ $data->metaKeywords }}</td>
                                    <td class="d-flex">
                                        <a class="btn btn-primary me-1"
                                            href="{{ route('chattogram.edit', encrypt($data->id)) }}"
                                            style="font-size: 13px; width: 40px; display: inline-block; text-align: center;">
                                            <i class="fa fa-edit" aria-hidden="true"></i>
                                        </a>
                                        <form action="{{ route('chattogram.delete') }}" method="POST"
                                            onsubmit="return confirm('Are you sure?')"
                                            style="display: inline-block; width: 40px; text-align: center;">
                                            @method('DELETE')
                                            @csrf
                                            <input type="hidden" name="chattogram_delete_id"
                                                value="{{ $data->id }}">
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




    @endsection
