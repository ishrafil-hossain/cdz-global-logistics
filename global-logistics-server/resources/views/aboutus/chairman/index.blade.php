@extends('layouts.app')
@section('content')



<body>
    <div class="text-center">
        <h4 class="mt-2 mb-2">Chairman Message</h4>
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
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ChairmanMessage">Add Chairman Message</button>
            <!-- Modal -->
            <div class="modal fade" id="ChairmanMessage" tabindex="-1" aria-labelledby="ChairmanMessageLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <!-- add form -->
                        <form action="{{ route('chairman.store') }}" method="POST" enctype="multipart/form-data">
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
                                            <label class="form-label">Chairman Name<span class="text-danger">*</span></label>
                                            <input type="text" name="name" class="form-control" placeholder="Md sabbir" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Chairman Designation<span class="text-danger">*</span></label>
                                            <input type="text" name="designation" class="form-control" placeholder="Managing director" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="form-label">Chairman Image<span class="text-danger">*</span></label>
                                            <input type="file" name="image" class="form-control" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Chairman Message<span class="text-danger">*</span></label>
                                            <textarea class="form-control" name="message" cols="30" rows="4"></textarea>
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
            <div class="table-responsive">
                <table id="datatablesSimple" class="table table-bordered table-striped">
                    <thead>
                        <tr class="text-capitalize">
                            <th>SL</th>
                            <th>Chairman Name</th>
                            <th>Chairman Designation</th>
                            <th>Chairman Image</th>
                            <th>Chairman Message</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($chairmanData as $key => $data)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $data->name }}</td>
                                <td>{{ $data->designation }}</td>
                                <td>
                                <img src="{{ asset('images/chair/' . $data->image) }}" alt="Image" style="width: 90px; height: 50px;">

                                </td>
                                <td>{{ $data->message }}</td>
                                <td class="d-flex">
                                    <a class="btn btn-primary me-1" href="{{ route('chairman.edit', encrypt($data->id)) }}" style="font-size: 13px; width: 40px; display: inline-block; text-align: center;">
                                        <i class="fa fa-edit" aria-hidden="true"></i>
                                    </a>
                                    <form action="{{ route('chairman.delete') }}" method="POST" onsubmit="return confirm('Are you sure?')" style="display: inline-block; width: 40px; text-align: center;">
                                        @method('DELETE')
                                        @csrf
                                        <input type="hidden" name="chairman_delete_id" value="{{ $data->id }}">
                                        <button class="btn btn-danger btn-sm" style="width: 40px;"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-danger">No data available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    



    @endsection
