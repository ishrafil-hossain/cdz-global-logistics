@extends('layouts.app')
@section('content')



<body>
    <div class="text-center">
        <h4 class="mt-2 mb-2">Authority Message</h4>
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
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Customer">Add Authority Message</button>
            <!-- Modal -->
            <div class="modal fade" id="Customer" tabindex="-1" aria-labelledby="CustomerLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">

                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <!-- add form -->
                        <form action="{{ route('authority.store') }}" method="POST" enctype="multipart/form-data">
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
                                            <label class="form-label">Director Name<span class="text-danger">*</span></label>
                                            <input type="text" name="director_name" class="form-control" placeholder="Md sabbir" required>

                                        </div>

                                        <div class="col-6">
                                            <label class="form-label">Director Designation<span class="text-danger">*</span></label>
                                            <input type="text" name="director_designation" class="form-control" placeholder="Managing director" required>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <div class="col-6">
                                            <label class="form-label">Director Image<span class="text-danger">*</span></label>
                                            <input type="file" name="director_image" class="form-control" required>

                                        </div>

                                        <div class="col-6">
                                            <label class="form-label">Director Message<span class="text-danger">*</span></label>
                                            <textarea class="form-control" name="director_message" cols="30" rows="4"></textarea>

                                        </div>


                                    </div>

                                    <div class="row">

                                        <div class="col-6">
                                            <label class="form-label">Chairmain Name<span class="text-danger">*</span></label>
                                            <input type="text" name="chairmain_name" class="form-control" placeholder="Md sabbir" required>

                                        </div>

                                        <div class="col-6">
                                            <label class="form-label">Chairmain Designation<span class="text-danger">*</span></label>
                                            <input type="text" name="chairman_designation" class="form-control" placeholder="CEO & MD" required>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <div class="col-6">
                                            <label class="form-label">Chairmain Image<span class="text-danger">*</span></label>
                                            <input type="file" name="chairman_image" class="form-control" required>

                                        </div>

                                        <div class="col-6">
                                            <label class="form-label">Chairmain Message<span class="text-danger">*</span></label>

                                            <textarea class="form-control" name="chairman_message" cols="30" rows="4"></textarea>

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
                        <th>Managing Name</th>
                        <th>Managing Designation</th>
                        <th>Managing Image</th>
                        <th>Managing Message</th>

                        <th>Chairmain Name</th>
                        <th>Chairman Designation</th>
                        <th>Chairman Image</th>
                        <th>Chairman Message</th>
                        <th>Action</th>
                    </tr>
                </thead>



                <tbody>
                    @forelse ($AuthorityData as $key => $data)
                    <tr>
                        <td>{{ $key + 1 }}</td>

                        <td>{{ $data->director_name }}</td>
                        <td>{{ $data->director_designation }}</td>

                        <td>
                            <img src="{{ asset('storage/images/authority/' . $data->director_image) }}" alt="Icon" style="width: 90px; height: 50px;">
                        </td>
                        <td>{{ $data->director_message }}</td>

                        <td>{{ $data->chairmain_name }}</td>
                        <td>{{ $data->chairman_designation }}</td>

                        <td>
                            <img src="{{ asset('storage/images/authority/' . $data->chairman_image) }}" alt="Icon" style="width: 90px; height: 50px;">
                        </td>
                        <td>{{ $data->chairman_message }}</td>

                        <td class="d-flex">
                            <a class="btn btn-primary me-1" href="{{ route('authority.edit', encrypt($data->id)) }}" style="font-size: 13px; width: 40px; display: inline-block; text-align: center;">
                                <i class="fa fa-edit" aria-hidden="true"></i>
                            </a>
                            <form action="{{ route('authority.delete') }}" method="POST" onsubmit="return confirm('Are you sure?')" style="display: inline-block; width: 40px; text-align: center;">
                                @method('DELETE')
                                @csrf
                                <input type="hidden" name="authority_delete_id" value="{{ $data->id }}">
                                <button class="btn btn-danger btn-sm" style="width: 40px;"><i class="fas fa-trash"></i></button>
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



    @endsection