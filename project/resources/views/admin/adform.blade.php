<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/gift-bag_5068826.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
</head>
<style>
    body{
        font-family: 'Lexend', sans-serif;
    }
</style>
<body>
    <h1>Registration</h1>
    <form action="{{url('admadd')}}" method="post" enctype="multipart/form-data">
        @csrf
        <label for="form-label">Name</label>
        <input type="text" name="name" id="name" class="form-control">
        @error('name')
        <div class="text-danger">{{$message}}</div>
        @enderror


        <label for="form-label">Age</label>
        <input type="text" name="age" id="age" class="form-control">
        @error('age')
        <div class="text-danger">{{$message}}</div>
        @enderror


        <label for="form-label">Gender</label>
        <input type="radio" name="gender" value="male" class="form-check-input">Male
        <input type="radio" name="gender" value="female" class="form-check-input">Female
        @error('gender')
        <div class="text-danger">{{$message}}</div>
        @enderror


        <label for="form-label">Phone</label>
        <input type="number" name="phone" id="phone" class="form-control">
        @error('phone')
        <div class="text-danger">{{$message}}</div>
        @enderror


        <label for="form-label">Email</label>
        <input type="text" name="email" id="email" class="form-control">
        @error('email')
        <div class="text-danger">{{$message}}</div>
        @enderror


        <label for="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control">
        @error('password')
        <div class="text-danger">{{$message}}</div>
        @enderror


        <label for="form-label">Profile</label>
        <input type="file" name="profile" id="profile" class="form-control">
        @error('profile')
        <div class="text-danger">{{$message}}</div>
        @enderror


        <button class="btn btn-success">Submit</button>
    </form>
</body>

</html>