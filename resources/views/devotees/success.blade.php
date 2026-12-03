<!DOCTYPE html>
<html>
<head>
    <title>Temple Registration Success</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
</head>

<body>

<div class="container mt-5">

    <div class="card shadow p-4 text-center">

        <h2 class="text-success">Temple Registered Successfully 🙏</h2>

        <hr>

        <p><strong>Temple Name:</strong> {{ $temple->name }}</p>

        <p><strong>Mobile:</strong> {{ $temple->mobile }}</p>

        <p><strong>Location:</strong> 
            {{ $temple->area }},
            {{ $temple->district }},
            {{ $temple->state }} - 
            {{ $temple->pincode }}
        </p>

        @if($temple->photo)
            <img src="{{ asset($temple->photo) }}" 
                 style="width:200px;margin-top:15px;">
        @endif

        <br><br>

        <a href="{{ route('welcome') }}" class="btn btn-primary">
            Go to Home
        </a>

    </div>

</div>

</body>
</html>