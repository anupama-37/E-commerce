<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gift-bag_5068826.png') }}">
    <link rel="stylesheet" href="{{asset('bootstrap-5.0.2-dist/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">

</head>
<style>
    body {
        font-family: 'Lexend', sans-serif;
    }

    .hover-warning:hover {
        color: #091D33 !important;
    }
</style>

<body style="background-color: #f0ecec;">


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





    <nav class="navbar navbar-expand-lg" style="background-color: #bdbdf9ff;">
        <div class="container">
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @foreach($res2 as $ress)
                    <li class="nav-item">
                        <a class="nav-link text-light hover-warning" href=" {{url('/category/'.$ress->category)}} ">{{ $ress->category }}</a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </nav>




    <h2 class="text-center mt-3">{{ $catname }}</h2>
    <div class="container mt-4">
        <div class="row">
            @foreach($res as $ress)
            <div class="col-md-3 mb-2 ">
                <div class="card m-3 border shadow" style="width: 16rem;height:370px">
                    <img src="{{url('images/'.$ress->cover)}}" class="card-img-top" height="190px" alt="...">
                    <div class="card-body text-center">
                        <h4 class="card-title ">{{$ress->productname}}</h4>
                        <h5>₹{{$ress->price}}</h5>
                        <div class="text-warning">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-half"></i>
                            <i class="bi bi-star"></i>
                        </div>
                        <!-- <p class="card-text">{{$ress->description}}</p> -->
                        <div class="d-grid m-3">
                            <a href="" class="btn btn-warning btn-block rounded-pill">Cart</a>

                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>



</body>

</html>