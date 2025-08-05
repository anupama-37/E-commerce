<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Profile</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gift-bag_5068826.png') }}">
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <style>
        body {
      font-family: 'Lexend', sans-serif;
      background-color: #f0ecec;
    }

    .profile-card {
      border-radius: 16px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .profile-pic {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 50%;
      margin-bottom: 15px;
    }

    input[readonly] {
      background-color: #f9f9f9 !important;
      border-color: #ced4da;
    }
    </style>
</head>

<body>
     <nav class="navbar shadow px-4 sticky-top" style="background-color: #091D33; color: white;">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <!-- <h1 class="navbar-brand m-0 fw-bold text-light" style="font-family: 'Great Vibes', cursive;">Shopzia</h1> -->
            <a href="{{url('userdb')}}" class="navbar-brand m-0 fw-bold text-light" style="font-family: 'Great Vibes', cursive;"><img src="{{ asset('images/gift-bag.png') }}" alt="Logo" style="height: 35px;" class="me-2">Shopzia</a>
            <div class="d-flex align-items-center gap-3">

                <a href="{{url('usercart')}}"><i class="bi bi-cart3 text-light" style="font-size: 25px;"></i></a>

                <a href="{{ url('logout') }}" class="text-light text-decoration-none">Logout</a>

                <a href="{{ url('userprofile') }}"><i class="bi bi-person-fill text-light" style="font-size: 30px;"></i></a>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card p-4 profile-card">
                    <div class="text-center mb-4">
                        <h2 class="mb-3">My Profile</h2>
                        <img src="{{url('images/'.$res->profile)}}" alt="Profile Picture" class="profile-pic" />
                    </div>

                    <form>
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" readonly class="form-control" value="{{$res->name}}" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Age</label>
                            <input type="text" readonly class="form-control" value="{{$res->age}}" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gender</label>
                            <input type="text" readonly class="form-control" value="{{$res->gender}}" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" readonly class="form-control" value="{{$res->address}}" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" readonly class="form-control" value="{{$res->phone}}" />
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Email</label>
                            <input type="email" readonly class="form-control" value="{{$res->email}}" />
                        </div>
                        <div class="text-center">
                            <a href="{{url('useredit')}}" class="btn btn-primary rounded-pill px-4">Edit</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>



</body>

</html>