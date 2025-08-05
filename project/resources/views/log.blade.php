<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Login Page</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gift-bag_5068826.png') }}">
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Lexend', sans-serif;
        }
    </style>
</head>

<body>
    <div class="container pt-5">
        <div class="row justify-content-center align-items-center">
            <!-- Left Side: Image -->
            <div class="col-md-6 text-center">
                <img src="{{ asset('images/—Pngtree—online shopping design concept people_6337625.png') }}" alt="Login Image" class="img-fluid" style="max-width: 100%; height: auto;">
            </div>

            <!-- Right Side: Login Card -->
            <div class="col-md-4">
                <div class="card shadow p-4">
                    <h4 class="text-center mb-4">Welcome Back.<br>Please Log In To Your Account.</h4>
                    <form action="{{ url('logadd') }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="text" name="email" id="email" class="form-control" placeholder="Enter Your Email">
                        </div>
                        @error('email')
                        <div class="text-danger">{{$message}}</div>
                        @enderror


                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Enter Your Password">
                        </div>
                        @error('password')
                        <div class="text-danger">{{$message}}</div>
                        @enderror

                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>

                    <div class="d-flex justify-content-evenly mt-2">
                        <a href="{{ url('forgot') }}">Forgot your Password?</a>
                        <a href="{{ url('userform') }}">New User?</a>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>