@extends('layouts.app')
@section('content')

    <body>
        <div class="text-center">
            <h4 class="mt-2 mb-2">Our Mission</h4>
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
                    Mission</button>
                <!-- Modal -->
                <div class="modal fade" id="Customer" tabindex="-1" aria-labelledby="CustomerLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">

                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <!-- add form -->
                            <form action="{{ route('mission.store') }}" method="POST" enctype="multipart/form-data">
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
                                                <label class="form-label">Short Description<span
                                                        class="text-danger">*</span></label>
                                                <textarea class="form-control" name="short_des" cols="30" rows="4" required></textarea>

                                            </div>
                                        </div>
                                        <div class="row">

                                            <div class="col-6">
                                                <label class="form-label">Information One<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="info_one" class="form-control"
                                                    placeholder="Prvide internation Standred services" required>

                                            </div>

                                            <div class="col-6">
                                                <label class="form-label">Information Two<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="info_two" class="form-control"
                                                    placeholder="Prvide internation Standred services" required>
                                            </div>
                                        </div>
                                        <div class="row">

                                            <div class="col-12">
                                                <label class="form-label">Image <span class="text-danger">*</span></label>
                                                <input type="file" name="image" class="form-control" required>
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
                            <th>Short Description</th>
                            <th>Information one</th>
                            <th>Information Two</th>
                            <th>Image</th>

                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($missionData as $key => $data)
                            <tr>
                                <td>{{ $key + 1 }}</td>

                                <td>{{ $data->title }}</td>
                                <td>{{ $data->short_des }}</td>
                                <td>{{ $data->info_one }}</td>
                                <td>{{ $data->info_two }}</td>
                                <td>
                                    <img src="{{ asset('storage/images/aboutus/mission/' . $data->image) }}" alt="Icon"
                                        style="width: 90px; height: 50px;">
                                </td>

                                <td class="d-flex">
                                    <a class="btn btn-primary me-1" href="{{ route('mission.edit', encrypt($data->id)) }}"
                                        style="font-size: 13px; width: 40px; display: inline-block; text-align: center;">
                                        <i class="fa fa-pencil" aria-hidden="true"></i>
                                    </a>
                                    <form action="{{ route('mission.delete') }}" method="POST"
                                        onsubmit="return confirm('Are you sure?')"
                                        style="display: inline-block; width: 40px; text-align: center;">
                                        @method('DELETE')
                                        @csrf
                                        <input type="hidden" name="mission_delete_id" value="{{ $data->id }}">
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



    @endsection
