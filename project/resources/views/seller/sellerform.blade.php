<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Registration</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gift-bag_5068826.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Lexend', sans-serif;
        }
    </style>
</head>

<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card w-100 shadow" style="max-width: 500px;">
            <div class="card-body p-4">
                <h3 class="text-center mb-4">Seller Registration</h3>
                <form action="{{url('seladd')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="form-label">Name</label>
                        <input type="text" name="name" id="name" class="form-control">
                        @error('name')
                        <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="form-label">Age</label>
                        <input type="text" name="age" id="age" class="form-control">
                        @error('age')
                        <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="form-label">Gender</label>
                        <input type="radio" name="gender" value="male" class="form-check-input">Male
                        <input type="radio" name="gender" value="female" class="form-check-input">Female
                        @error('gender')
                        <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="form-label">Address</label>
                        <input type="text" name="address" id="address" class="form-control">
                        @error('address')
                        <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="form-label">Phone</label>
                        <input type="number" name="phone" id="phone" class="form-control">
                        @error('phone')
                        <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="form-label">Email</label>
                        <input type="text" name="email" id="email" class="form-control">
                        @error('email')
                        <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control">
                        @error('password')
                        <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="form-label">Profile</label>
                        <input type="file" name="profile" id="profile" class="form-control">
                        @error('profile')
                        <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <button class="btn btn-warning">Submit</button>
                    <a href="{{ url('log') }}">Already a user?</a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>