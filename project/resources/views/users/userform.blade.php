<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Registration</title>
  <link rel="icon" type="image/png" href="{{ asset('images/gift-bag_5068826.png') }}">
  <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Lexend', sans-serif;
    }
  </style>
</head>

<body class="bg-light">
  <div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card w-100 shadow" style="max-width: 500px;">
      <div class="card-body p-4">
        <h3 class="text-center mb-4">User Registration</h3>
        <form action="{{url('usradd')}}" method="post" enctype="multipart/form-data">
          @csrf

          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter your name" />
            @error('name')
            <div class="text-danger">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Age</label>
            <input type="text" name="age" class="form-control" placeholder="Enter your age" />
            @error('age')
            <div class="text-danger">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label class="form-label d-block">Gender</label>
            <div class="form-check form-check-inline">
              <input type="radio" name="gender" value="male" class="form-check-input" id="male" />
              <label class="form-check-label" for="male">Male</label>
            </div>
            <div class="form-check form-check-inline">
              <input type="radio" name="gender" value="female" class="form-check-input" id="female" />
              <label class="form-check-label" for="female">Female</label>
            </div>
            @error('gender')
            <div class="text-danger">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control" placeholder="Enter your address" />
            @error('address')
            <div class="text-danger">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="number" name="phone" class="form-control" placeholder="Enter your phone number" />
            @error('phone')
            <div class="text-danger">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter your email" />
            @error('email')
            <div class="text-danger">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter your password" />
            @error('password')
            <div class="text-danger">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Profile</label>
            <input type="file" name="profile" class="form-control" />
            @error('profile')
            <div class="text-danger">{{ $message }}</div>
            @enderror
          </div>

          <button type="submit" class="btn btn-warning w-100">Submit</button>

          <div class="text-center mt-3">
            <a href="{{ url('log') }}">Already a user?</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>

</html>