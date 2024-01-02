@extends('layouts.app')
@section('content')

</head>

<body>
<div class="text-center">
    <h4 class="mt-2 mb-2"> Request A Quote</h4>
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
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#RequestQuote">Add RequestQuote</button>
        <!-- Modal -->
        <div class="modal fade" id="RequestQuote" tabindex="-1" aria-labelledby="RequestQuoteLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <!-- add form -->
                    <form action="{{ route('requestquote.store') }}" method="POST" enctype="multipart/form-data">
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
                                        <label class="form-label">Sub Title<span class="text-danger">*</span></label>
                                        <input type="text" name="sub_title" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label class="form-label">RequestQuote Banner<span class="text-danger">*</span></label>
                                        <input type="file" name="banner" class="form-control" required>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Phone Number<span class="text-danger">*</span></label>
                                        <input type="text" name="phone" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email<span class="text-danger">*</span></label>
                                        <input type="email" name="email" class="form-control" required>
                                    </div>
                                </div>
                                <br>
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
            <table id="datatablesSimple" class="table table-bordered">
                <thead>
                    <tr class="text-capitalize">
                        <th>SL</th>
                        <th>Title</th>
                        <th>Sub_title</th>
                        <th>Banner</th>
                        <th>Phone </th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($requestquoteData as $key => $requestquote )
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $requestquote->title }}</td>
                            <td>{{ $requestquote->sub_title }}</td>
                            <td>
                                <img src="{{ asset('storage/images/RequestQuoteBanner/' . $requestquote->banner) }}" alt="Icon" style="width: 90px; height: 50px;">
                            </td>
                            <td>{{ $requestquote->phone }}</td>
                            <td>{{ $requestquote->email }}</td>
                            <td class="d-flex">
                                <a class="btn btn-primary me-1" href="{{ route('requestquote.edit', encrypt($requestquote->id)) }}" style="font-size: 13px; width: 40px; display: inline-block; text-align: center;">
                                    <i class="fa fa-edit" aria-hidden="true"></i>
                                </a>
                                <form action="{{ route('requestquote.delete') }}" method="POST" onsubmit="return confirm('Are you sure?')" style="display: inline-block; width: 40px; text-align: center;">
                                    @method('DELETE')
                                    @csrf
                                    <input type="hidden" name="requestquote_delete_id" value="{{ $requestquote->id }}">
                                    <button class="btn btn-danger btn-sm" style="width: 40px;"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-danger">No data available</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>




@endsection
