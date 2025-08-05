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
</head>
<style>
    body {
        font-family: 'Lexend', sans-serif;
        background-color: #f0ecec;
    }
</style>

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

                <div class="card shadow-lg rounded-4" style="border-radius: 16px;">
                    <div class="card-body p-4 text-center">
                        <h1>Edit Profile</h1>
                        <form action="{{url('userupdate', [$res->id])}}" method="post" enctype="multipart/form-data">
                            @csrf

                            <!-- <label for="form-label">Profile</label> -->
                            <img src="{{url('images/'.$res->profile)}}" alt="" width="100">
                            <input type="file" name="profile" id="profile" class="form-control">

                            <div class="mb-3 text-start">
                                <label for="form-label">Name</label>
                                <input type="text" name="name" id="name" value="{{$res->name}}" class="form-control">
                            </div>

                            <div class="mb-3 text-start">
                                <label for="form-label">Age</label>
                                <input type="text" name="age" id="age" value="{{$res->age}}" class="form-control">
                            </div>

                            <div class="mb-3 text-start">
                                <label for="form-label">Gender</label>
                                <input type="radio" name="gender" value="male" class="form-check-input"
                                    {{$res->gender == 'male' ? 'checked':''}}>
                                <label for="form-check-label">Male</label>

                                <input type="radio" name="gender" value="female" class="form-check-input"
                                    {{$res->gender == 'female' ? 'checked':''}}>
                                <label for="form-check-label">Female</label>
                            </div>

                            <div class="mb-3 text-start">
                                <label for="form-label">Address</label>
                                <input type="text" name="address" id="address" value="{{$res->address}}" class="form-control">
                            </div>

                            <div class="mb-3 text-start">
                                <label for="form-label">Phone</label>
                                <input type="number" name="phone" id="phone" value="{{$res->phone}}" class="form-control">
                            </div>

                            <div class="mb-3 text-start">
                                <label for="form-label">Email</label>
                                <input type="text" name="email" id="email" value="{{$res->email}}" class="form-control">
                            </div>

                            <div class="mb-3 text-start">
                                <label for="form-label">New Password</label>
                                <input type="password" name="password" id="password" value="{{$res->password}}" class="form-control">
                            </div>

                            <button class="btn btn-primary">Submit</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>