<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>

<body>
    <h1>fornt page</h1>

    <div class="container">
        <div class="card" style="width: 18rem;">
            @if ($allData)
            <img class="card-img-top" src="..." alt="Card image cap">
            <div class="card-body">
                <h5 class="card-title">{{$allData->title}}</h5>
                <p class="card-text">{{ $allData->sub_title }}</p>
                <a href="#" class="btn btn-primary">Go somewhere</a>
            </div>
            @endif
        </div>




    </div>


    <h1 class="text-center">service</h1>
    <div class="container">
        @forelse ($serviceData as $index => $data)
        @if ($index % 3 === 0)
        <div class="row">
            @endif

            <div class="col-md-4">
                <div class="card" style="width: 18rem;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $data['service_name'] }}</h5>
                        <p class="card-text">{{ $data['sub_title'] }}</p>
                        <p class="card-text">{{ $data['short_description'] }}</p>
                        <p class="card-text">{{ $data['hover_description'] }}</p>
                        <p class="card-text">{{ $data['main_title'] }}</p>

                        <a href="{{ route('service.idby', $data->service_name) }}" class="btn btn-primary stretched-link">Details</a>
                    </div>
                </div>


            </div>

            @if (($index + 1) % 3 === 0 || $loop->last)
        </div>
        @endif
        @empty
        <div class="card-body">
            <p class="card-text">No data available</p>
        </div>
        @endforelse
    </div>

