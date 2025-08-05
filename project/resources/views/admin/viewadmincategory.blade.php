<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Category</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gift-bag_5068826.png') }}">
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">


    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-
     alpha/css/bootstrap.css" rel="stylesheet">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
</head>
<style>
    body {
        font-family: 'Lexend', sans-serif;
        background-color: #f0ecec;
    }

    .sidebar {
        height: 100vh;
        width: 250px;
        background-color: #ffffff;
        border-right: 1px solid #ddd;
        padding: 20px;
        position: fixed;
    }

    .sidebar a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px;
        color: #333;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        transition: 0.3s;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background-color: #f1f3f5;
    }

    .sidebar a .bi {
        font-size: 1.2rem;
    }

    .notification-dot {
        width: 8px;
        height: 8px;
        background-color: red;
        border-radius: 50%;
        margin-left: auto;
    }
</style>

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

    <div class="sidebar">


        <a href="{{url('admindb')}}"><i class="bi bi-house-door"></i> Home <i class="bi bi-chevron-right ms-auto"></i></a>
        <a href="{{url('addcategory')}}"><i class="bi bi-folder-plus"></i>Add Category</a>
        <a href="{{url('viewadmincategory')}}"><i class="bi bi-grid"></i>View Category</a>
        <a href="{{url('adminviewproduct')}}"><i class="bi bi-stars"></i>View Products</a>
        <a href="{{url('adminorder')}}"><i class="bi bi-receipt"></i>View Orders</a>
        <a href="{{url('adviewusers')}}"><i class="bi bi-people"></i>View Users</a>
        <a href="{{url('viewseller')}}"><i class="bi bi-person-badge"></i>View Sellers</a>
    </div>


    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow p-4 text-center" style="border-radius: 12px;">
                    <h4 class="mb-4 fw-bold">Categories</h4>
                    <table class="table fs-5">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Category</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($res as $ress)
                            <tr>
                                <td>{{$ress->id}}</td>
                                <td>{{$ress->category}}</td>
                                <td>
                                    <a href="{{ url('adcatedit', [$ress->id]) }}">
                                        <i class="bi bi-pencil-square me-1 text-primary"></i>
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ url('adcatdel', [$ress->id]) }}" onclick="return confirm('Are you sure you want to delete this category?')">
                                        <i class="bi bi-trash3-fill me-1 text-danger"></i>
                                    </a>
                                </td>

                            </tr>
                            @endforeach
                        </tbody>

                </div>

            </div>
        </div>
    </div>

    <script>
        @if(Session::has('message'))
        toastr.options = {
            "closeButton": true,
            "progressBar": true
        }
        toastr.success("{{ session('message') }}");
        @endif

        @if(Session::has('error'))
        toastr.options = {
            "closeButton": true,
            "progressBar": true
        }
        toastr.error("{{ session('error') }}");
        @endif
    </script>
</body>

</html>