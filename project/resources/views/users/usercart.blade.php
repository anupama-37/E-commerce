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
    }

    /* .nav-link.text-light {
        color: white !important;
    } */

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

                <a href="{{ url('logout') }}" class="text-light text-decoration-none"></i> Logout</a>

                <a href="{{ url('userprofile') }}"><i class="bi bi-person-fill text-light" style="font-size: 30px;"></i></a>
            </div>
        </div>
    </nav>



    <div class="container mt-3">
        <h2 class="mb-4">My Cart</h2>

        <div class="row">
            <div class="col-9">
                @foreach($res as $ress)
                <div class="card mb-4 shadow-sm p-3" style="border-radius: 12px;">
                    <div class="row align-items-center">


                        <div class="col-md-2 text-center">
                            <img src="{{ url('images/'.$ress->cover) }}" alt="Product Image" class="img-fluid rounded" style="max-height: 100px;">
                        </div>


                        <div class="col-md-3">
                            <h5 class="mb-0">{{ $ress->title }}</h5>
                        </div>


                        <div class="col-md-3">
                            <form action="{{ url('updatequantity/'.$ress->id) }}" method="post" class="d-flex align-items-center">
                                @csrf
                                <a href="{{url('decrement/'.$ress->id)}}" class="text-dark"><i class="bi bi-dash-square fs-5"></i></a>
                                <span class="mx-2">{{ $ress->quantity }}</span>
                                <a href="{{url('increment/'.$ress->id)}}" class="text-dark"><i class="bi bi-plus-square fs-5"></i></a>
                                <a href="{{ url('delecart/'.$ress->id) }}" class="ms-3 text-danger">
                                    <i class="bi bi-trash-fill fs-5"></i>
                                </a>
                            </form>
                        </div>


                        <div class="col-md-2 text-center">
                            <div><strong>Price</strong></div>
                            <div>₹{{ $ress->price }}</div>
                        </div>


                        <div class="col-md-2 text-center">
                            <div><strong>Total</strong></div>
                            <div>₹{{ $ress->price * $ress->quantity }}</div>
                        </div>

                    </div>
                </div>
                @endforeach

            </div>


            <div class="col-3">

                <div class=" justify-content-end">
                    <div class="card p-4 sticky-top shadow" style="border-radius: 12px;">
                        <h3 class="mb-3">Cart Summary</h4>

                            <h5>Total Items: {{ $res->count() }} </h5>

                            <h5>Cart Total: ₹{{ $res->sum('total') }}</h5>


                            <a href="{{url('checkout')}}" class="btn btn-warning rounded-pill">Proceed to Checkout</a>
                    </div>

                </div>


            </div>


        </div>
    </div>

</body>

</html>