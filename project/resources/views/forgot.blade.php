<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Your Password?</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gift-bag_5068826.png') }}">
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <style>
        body {
            height: 100%;
            margin: 0;
            font-family: 'Lexend', sans-serif;


        }

        .center-wrapper {
            height: 100vh;
        }

        .card {
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>

<body>
    <div class="d-flex justify-content-center align-items-center center-wrapper">
        <div class="card shadow p-4">
            <h4 class="text-center mb-4">Forgot Your Password?</h4>
            <form action="{{url('getforgot')}}" method="post">
                @csrf
                <div class="mb-2">
                    <label for="email" class="form-label">Email</label>
                    <input type="text" name="email" id="email" class="form-control" placeholder="Enter Your Email">
                </div>
                @error('email')
                <div class="text-danger">{{$message}}</div>
                @enderror
                <div class="mb-2">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="number" name="phone" id="phone" class="form-control" placeholder="Enter Your Number">
                </div>
                @error('phone')
                <div class="text-danger">{{$message}}</div>
                @enderror
                <button class="btn btn-primary">Confirm</button>
            </form>
        </div>
    </div>
</body>

</html>