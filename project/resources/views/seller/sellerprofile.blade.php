<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gift-bag_5068826.png') }}">
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Lexend', sans-serif;
    }
</style>
</head>

<body style="background-color: #f0ecec;">
    <nav class="navbar shadow px-4 sticky-top" style="background-color: #091D33; color: white;">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <!-- <h1 class="navbar-brand m-0 fw-bold text-light" style="font-family: 'Great Vibes', cursive;">Shopzia</h1> -->
      <a href="{{url('sellerdb')}}" class="navbar-brand m-0 fw-bold text-light" style="font-family: 'Great Vibes', cursive;"><img src="{{ asset('images/gift-bag.png') }}" alt="Logo" style="height: 35px;" class="me-2">Shopzia</a>
      <div class="d-flex align-items-center gap-3">

        <a href="{{ url('logout') }}" class="text-light text-decoration-none">Logout</a>

        <a href="{{ url('sellerprofile') }}"><i class="bi bi-person-fill text-light" style="font-size: 30px;"></i></a>
      </div>
    </div>
  </nav>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-lg rounded-4" style="border-radius: 12px;">
                    <div class="card-body p-4 text-center">

                        <h3 class="mb-4">My Profile</h3>
                        <!-- Profile Image -->
                        <img src="{{url('images/'.$res->profile)}}" class="rounded-circle mb-3" alt="Profile" width="100" height="100">



                        <!-- Profile Fields -->
                        <form>
                            <div class="mb-3 text-start">
                                <label class="form-label"><strong>Name</strong></label>
                                <input type="text" class="form-control bg-white" value="{{$res->name}}" disabled>
                            </div>

                            <div class="mb-3 text-start">
                                <label class="form-label"><strong>Age</strong></label>
                                <input type="text" class="form-control bg-white" value="{{$res->age}}" disabled>
                            </div>

                            <div class="mb-3 text-start">
                                <label class="form-label"><strong>Gender</strong></label>
                                <input type="text" class="form-control bg-white" value="{{$res->gender}}" disabled>
                            </div>

                            <div class="mb-3 text-start">
                                <label class="form-label"><strong>Address</strong></label>
                                <input type="text" class="form-control bg-white" value="{{$res->address}}" disabled>
                            </div>

                            <div class="mb-3 text-start">
                                <label class="form-label"><strong>Phone</strong></label>
                                <input type="text" class="form-control bg-white" value="{{$res->phone}}" disabled>
                            </div>

                            <div class="mb-3 text-start">
                                <label class="form-label"><strong>Email</strong></label>
                                <input type="email" class="form-control bg-white" value="{{$res->email}}" disabled>
                            </div>

                            <!-- Edit Button -->
                            <a href="{{url('selleredit')}}"class="btn btn-warning mt-3 rounded-pill d-block text-center mx-auto"style="width: 100px;">Edit</a>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</body>

</html>