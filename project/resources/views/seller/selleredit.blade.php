<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gift-bag_5068826.png') }}">
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Lexend', sans-serif;
    }
</style>
</head>

<body style="background-color: #f0ecec;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-lg rounded-4" style="border-radius: 12px;">
                    <div class="card-body p-4 text-center">
                        <h4>Edit Profile</h4>
                        <form action="{{url('sellerupdate', [$res->id])}}" method="post" enctype="multipart/form-data">
                            @csrf

                            <!-- <label for="form-label">Profile</label> -->
                            <img src="{{url('images/'.$res->profile)}}" alt="" width="100" class="rounded-circle mb-3">
                            <input type="file" name="profile" id="profile" class="form-control">

                            <div class="mb-3 text-start">
                                <label for="form-label"><strong>Name</strong></label>
                                <input type="text" name="name" id="name" value="{{$res->name}}" class="form-control">
                            </div>

                            <div class="mb-3 text-start">
                                <label for="form-label"><strong>Age</strong></label>
                                <input type="text" name="age" id="age" value="{{$res->age}}" class="form-control">
                            </div>

                            <div class="mb-3 text-start">
                                <label for="form-label"><strong>Gender</strong></label>
                                <input type="radio" name="gender" value="male" class="form-check-input"
                                    {{$res->gender == 'male' ? 'checked':''}}>
                                <label for="form-check-label">Male</label>

                                <input type="radio" name="gender" value="female" class="form-check-input"
                                    {{$res->gender == 'female' ? 'checked':''}}>
                                <label for="form-check-label">Female</label>
                            </div>

                            <div class="mb-3 text-start">
                                <label for="form-label"><strong>Address</strong></label>
                                <input type="text" name="address" id="address" value="{{$res->address}}" class="form-control">
                            </div>

                            <div class="mb-3 text-start">
                                <label for="form-label"><strong>Phone</strong></label>
                                <input type="number" name="phone" id="phone" value="{{$res->phone}}" class="form-control">
                            </div>

                            <div class="mb-3 text-start">
                                <label for="form-label"><strong>Email</strong></label>
                                <input type="text" name="email" id="email" value="{{$res->email}}" class="form-control">
                            </div>

                            <div class="mb-3 text-start">
                                <label for="form-label"><strong>New Password</strong></label>
                                <input type="password" name="password" id="password" value="{{$res->password}}" class="form-control">
                            </div>
                            <button class="btn btn-warning rounded-pill">Submit</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>