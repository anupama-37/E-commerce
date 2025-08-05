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

    table {
        background-color: white !important;
        border-radius: 12px;
        overflow: hidden;
    }
</style>

<body>
    <nav class="navbar shadow px-4" style="background-color: #091D33; color: white;">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <!-- <h1 class="navbar-brand m-0 fw-bold text-light" style="font-family: 'Great Vibes', cursive;">Shopzia</h1> -->
            <a href="{{url('userdb')}}" class="navbar-brand m-0 fw-bold text-light" style="font-family: 'Great Vibes', cursive;"><img src="{{ asset('images/gift-bag.png') }}" alt="Logo" style="height: 35px;" class="me-2">Shopzia</a>
            <div class="d-flex align-items-center gap-3">

                <a href="{{url('usercart')}}"><i class="bi bi-cart3 text-light" style="font-size: 25px;"></i></a>

                <a href="{{ url('logout') }}" class="text-light text-decoration-none"></i> Logout</a>

                <a href="{{ url('userprofile') }}"><i class="bi bi-person-fill text-light" style="font-size: 30px;"></i></a>
            </div>
        </div>
    </nav>


    <div class="container mt-3">
        <div class="row">
            <!-- Cart Table Left -->
            <div class="col-md-9">
                <table class="table  shadow text-center align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Cover</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($res as $ress)
                        <tr>
                            <td>{{ $ress->title }}</td>
                            <td><img src="{{ url('images', $ress->cover) }}" alt="" width="100px"></td>
                            <td>{{ $ress->quantity }}</td>
                            <td>₹{{ $ress->price }}</td>
                            <td>₹{{ $ress->total }}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td colspan="4" class="text-end fw-bold">Total:</td>
                            <td class="fw-bold">₹{{ $sum }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Shipping Address Right -->
            <div class="col-md-3">
                <div class="card p-4 shadow sticky-top" style="top: 80px; background-color: white; border-radius: 12px;">
                    <h4 class="mb-3">Shipping Address</h4>
                    <form action="{{url('placeorder')}}" method="post">
                        @csrf
                        <input type="hidden" name="uid" value="{{ session('id') }}">

                        <div class="mb-2">
                            <label for="address">Address:</label>
                            <input type="text" name="address" id="address" class="form-control" placeholder="Enter Your Address">
                        </div>

                        <div class="mb-2">
                            <label for="pin">Pin:</label>
                            <input type="text" name="pin" id="pin" class="form-control" placeholder="Pin Code">
                        </div>

                        <div class="mb-2">
                            <label for="post">Post:</label>
                            <input type="text" name="post" id="post" class="form-control" placeholder="Post">
                        </div>

                        <div class="mb-2">
                            <label for="housename">House Name:</label>
                            <input type="text" name="housename" id="housename" class="form-control" placeholder="Enter your House Name">
                        </div>

                        <div class="mb-3">
                            <label for="landmark">Landmark:</label>
                            <input type="text" name="landmark" id="landmark" class="form-control" placeholder="Enter Your Landmark">
                        </div>

                        <button class="btn btn-warning rounded-pill w-100">Order</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>


</body>

</html>