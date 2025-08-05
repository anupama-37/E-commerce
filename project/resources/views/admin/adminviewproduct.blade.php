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
    <nav class="navbar shadow px-4 sticky-top" style="background-color: #091D33; color: white;">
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





    <!-- <h1>Products</h1> -->
    <div class="container py-4 d-flex justify-content-center">
        <div class="col-12 col-md-10 col-lg-9">
            <div class="card shadow rounded-4 p-3" style="border-radius: 12px;">
                <div class="table-responsive">
                    <table class="table table-hover table-borderless border-bottom align-middle mb-0">
                        <thead class="table-light border-bottom">
                            <tr>
                                <th>ID</th>
                                <th>Seller Id</th>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Description</th>
                                <th>Category</th>
                                <th>Nos</th>
                                <th>Cover</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($res as $ress)
                            <tr class="border-bottom">
                                <td>{{ $ress->id }}</td>
                                <td>{{ $ress->sid }}</td>
                                <td>{{ $ress->productname }}</td>
                                <td>₹{{ $ress->price }}</td>
                                <td>{{ $ress->description }}</td>
                                <td>{{ $ress->categoryname }}</td>
                                <td>{{ $ress->nos }}</td>
                                <td>
                                    <img src="{{ url('images/', $ress->cover) }}" alt="Product" style="width: 70px;">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>

</html>