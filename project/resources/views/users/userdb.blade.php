<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome User</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gift-bag_5068826.png') }}">
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">

</head>
<style>
    body {
        font-family: 'Lexend', sans-serif;
    }

    .nav-link.text-light {
        color: white !important;
    }

    .nav-link.text-light:hover {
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

                <a href="{{ url('logout') }}" class="text-light text-decoration-none">Logout</a>

                <a href="{{ url('userprofile') }}"><i class="bi bi-person-fill text-light" style="font-size: 30px;"></i></a>
            </div>
        </div>
    </nav>





    <nav class="navbar navbar-expand-lg shadow rounded-bottom-4" style="background-color: #bdbdf9ff;">
        <div class="container">
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @foreach($res as $ress)
                    <li class="nav-item">
                        <a class="nav-link text-light hover-warning" href=" {{url('/category/'.$ress->category)}} ">{{ $ress->category }}</a>
                    </li>
                    @endforeach
                </ul>

                <div class="d-flex ms-auto">
                    <a href="{{ url('vieworders') }}" class="nav-link text-light fw-semibold">
                        <i class="bi bi-bag-check-fill me-1"></i>View Orders
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- <div class="">
    <h1>Welcome {{session('name')}}</h1>
</div> -->

    <h1 class="text-center">All Products</h1>

    <!-- <a href="">All</a> -->

    <div class="container mt-4">
        <div class="row">
            @foreach($res2 as $ress)
            <div class="col-md-3 mb-2 ">
                <div class="card m-3 shadow-sm rounded" style="width: 16rem; height: 370px;">
                    <img src="{{url('images/',$ress->cover)}}" class="card-img-top" height="190px" alt="...">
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

                            <a href="{{ url('addtocart/' . $ress->id) }}" class="btn btn-warning btn-block rounded-pill">Cart</a>


                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    @if(session('message'))
    <script>
        alert("{{ session('message') }}");
    </script>
    @endif


    <footer style="background-color: #091D33;" class="pt-5 pb-3">
        <div class="container">
            <div class="row text-start">

                <!-- My Account -->
                <div class="col-md-3 mb-4" style="color: white;">
                    <h5 class="mb-3">My Account</h5>
                    <p>Lorem ipsum is placeholder text commonly used in the graphic, print, and publishing industries for previewing layouts.</p>
                    <form class="d-flex">
                        <input type="email" class="form-control me-2" placeholder="Your Email Address">
                        <button class="btn btn-warning">Subscribe</button>
                    </form>
                </div>

                <!-- Contact -->
                <div class="col-md-3 mb-4">
                    <div style="color: white;">
                        <h5 class="mb-3">Contact</h5>
                        <p>2/45 Tower Street, New York, USA</p>
                        <p>0012 678 8899</p>
                        <p>contact@shopzia.com</p>
                        <p>www.shopzia.com</p>
                    </div>
                    <div class="d-flex gap-3 mt-2">
                        <a href="#"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#"><i class="bi bi-twitter fs-5"></i></a>
                        <a href="#"><i class="bi bi-globe fs-5"></i></a>
                        <a href="#"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#"><i class="bi bi-linkedin fs-5"></i></a>
                    </div>
                </div>

                <!-- Information -->
                <div class="col-md-3 mb-4">
                    <h5 class="mb-3 text-white">Information</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white text-decoration-none">New Products</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Top Sellers</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Our Blog</a></li>
                        <li><a href="#" class="text-white text-decoration-none">About Our Shop</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Secure Shopping</a></li>
                    </ul>
                </div>


                <!-- Instagram
                <div class="col-md-3 mb-4">
                    <h5 class="mb-3">Instagram</h5>
                    <p>[Your Instagram feed or image thumbnails can go here]</p>
                </div> -->

            </div>

            <div class="text-center pt-3 border-top mt-4" style="color: white;">
                <p class="mb-0">&copy; Copyright by <strong>Shopzia</strong></p>
            </div>
        </div>
    </footer>


</body>

</html>