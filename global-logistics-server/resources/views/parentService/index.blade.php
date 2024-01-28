@extends('layouts.app')
@section('content')

<body>
    <div class="text-center">
        <h4 class="mt-2 mb-2"> Service Includes List</h4>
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
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Customer">Add Service Includes</button>
            <!-- Modal -->
            <div class="modal fade" id="Customer" tabindex="-1" aria-labelledby="CustomerLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="CustomerLabel">Service Includes</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <!-- add form -->
                        <form action="{{ route('parentService.store') }}" method="POST" enctype="multipart/form-data">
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
                                            <label class="form-label">Service Name <span class="text-danger">*</span></label>
                                            <select class="form-control" name="service_id">
                                                <option value="">Select a Service Name</option>
                                                @foreach ($parentService as $parentServiceData)
                                                <option value="{{ $parentServiceData->id }}">
                                                    {{ $parentServiceData->title }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
    
                                        <div class="col-md-6">
                                            <label class="form-label">Service Includes <span class="text-danger">*</span></label>
                                            <input type="text" name="service_includes" class="form-control" required>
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
                            <th>Service Name</th>
                            <th>Service Includes</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($allParentServices as $key => $allParentData)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $allParentData->service->title ?? 'N/A' }}</td>
                            <td>{{ $allParentData->service_includes }}</td>
    
                            <td class="d-flex">
                                <a class="btn btn-primary me-1" href="{{ route('parentService.edit', encrypt($allParentData->id)) }}" style="font-size: 13px; width: 40px; display: inline-block; text-align: center;">
                                    <i class="fa fa-edit" aria-hidden="true"></i>
                                </a>
    
                                <form action="{{ route('parentService.delete') }}" method="POST" onsubmit="return confirm('Are you sure?')" style="display: inline-block; width: 40px; text-align: center;">
                                    @method('DELETE')
                                    @csrf
                                    <input type="hidden" name="service_include_id" value="{{ $allParentData->id }}">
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
    </div>
    




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
</body>


@endsection