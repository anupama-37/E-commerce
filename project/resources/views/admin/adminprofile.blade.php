<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Profile</title>
  <link rel="icon" type="image/png" href="{{ asset('images/gift-bag_5068826.png') }}">
  <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Lexend', sans-serif;
      background-color: #f0ecec;
    }
  </style>
</head>

<body>

<nav class="navbar shadow px-4" style="background-color: #091D33; color: white;">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <!-- <h1 class="navbar-brand m-0 fw-bold text-light" style="font-family: 'Great Vibes', cursive;">Shopzia</h1> -->
            <a href="{{url('admindb')}}" class="navbar-brand m-0 fw-bold text-light" style="font-family: 'Great Vibes', cursive;"><img src="{{ asset('images/gift-bag.png') }}" alt="Logo" style="height: 35px;" class="me-2">Shopzia</a>
            <div class="d-flex align-items-center gap-3">

                <a href="{{ url('logout') }}" class="text-light text-decoration-none"></i> Logout</a>

                <a href="{{ url('adminprofile') }}"><i class="bi bi-person-fill text-light" style="font-size: 30px;"></i></a>
            </div>
        </div>
    </nav>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6">

        <div class="card shadow-lg rounded-4">
          <div class="card-body p-4">

            <h2 class="text-center mb-4">My Profile</h2>
            <div class="text-center">
              <img src="{{url('images/'.$res->profile)}}" alt="Profile Picture" class="profile-pic" width="100" height="100">
            </div>

            <form>
              <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" value="{{$res->name}}" disabled>
              </div>

              <div class="mb-3">
                <label class="form-label">Age</label>
                <input type="text" class="form-control" value="{{$res->age}}" disabled>
              </div>

              <div class="mb-3">
                <label class="form-label">Gender</label>
                <input type="text" class="form-control" value="{{$res->gender}}" disabled>
              </div>


              <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" class="form-control" value="{{$res->phone}}" disabled>
              </div>

              <div class="mb-4">
                <label class="form-label">Email</label>
                <input type="text" class="form-control" value="{{$res->email}}" disabled>
              </div>

              <div class="text-center">
                <a href="{{url('adminedit')}}" class="btn btn-primary rounded-pill px-4">Edit</a>
              </div>
            </form>

          </div>
        </div>

      </div>
    </div>
  </div>
</body>

</html>
