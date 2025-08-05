<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gift-bag_5068826.png') }}">
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">

</head>

<body style="background-color: #f0ecec; font-family: 'Lexend', sans-serif;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-lg rounded-4">
                    <div class="card-body p-4 text-center">
                        <h3>Edit Profile</h3>
                        <form action="{{url('adminupdate',[$res->id])}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3 text-start">
                                <label for="form-label">Profile</label>
                                <img src="{{url('images/'.$res->profile)}}" alt="" width="100">
                                <input type="file" name="profile" id="profile" class="form-control">
                            </div>
                            <div class="mb-3 text-start">
                                <label for="form-label">Name</label>
                                <input type="text" name="name" value="{{$res->name}}" id="name" class="form-control">
                            </div>

                            <div class="mb-3 text-start">
                                <label for="form-label">Age</label>
                                <input type="text" name="age" id="age" value="{{$res->age}}" class="form-control">
                            </div>

                            <div class="mb-3 text-start">
                                <label for="form-label">Gender</label>
                                <input type="radio" name="gender" value="male" class="form-check-input"
                                    {{$res->gender == 'male' ? 'checked': ''}}>Male
                                
                                    <input type="radio" name="gender" value="female" class="form-check-input"
                                        {{$res->gender == 'female' ? 'checked': ''}}>Female
                                </div>

                                <div class="mb-3 text-start">
                                    <label for="form-label">Phone</label>
                                    <input type="number" name="phone" value="{{$res->phone}}" id="phone" class="form-control">
                                </div>

                                <div class="mb-3 text-start">
                                    <label for="form-label">Email</label>
                                    <input type="text" name="email" id="email" value="{{$res->email}}" class="form-control">

                                </div>
                                <div class="mb-3 text-start">
                                    <label for="form-label">Password</label>
                                    <input type="password" name="password" id="password" value="{{$res->password}}" class="form-control">
                                </div>


                                <button class="btn btn-primary rounded-pill px-4">Submit</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>

</html>