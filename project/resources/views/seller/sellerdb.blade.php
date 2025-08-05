<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome Seller</title>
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

  <nav class="navbar shadow px-4" style="background-color: #091D33; color: white;">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <!-- <h1 class="navbar-brand m-0 fw-bold text-light" style="font-family: 'Great Vibes', cursive;">Shopzia</h1> -->
      <a href="{{url('sellerdb')}}" class="navbar-brand m-0 fw-bold text-light" style="font-family: 'Great Vibes', cursive;"><img src="{{ asset('images/gift-bag.png') }}" alt="Logo" style="height: 35px;" class="me-2">Shopzia</a>
      <div class="d-flex align-items-center gap-3">

        <a href="{{ url('logout') }}" class="text-light text-decoration-none">Logout</a>

        <a href="{{ url('sellerprofile') }}"><i class="bi bi-person-fill text-light" style="font-size: 30px;"></i></a>
      </div>
    </div>
  </nav>

  <!-- <h1>Welcome {{session('name')}}</h1> -->
  <!-- <a href="{{url('viewcategory')}}">View Category</a> -->
  <!-- <a href="{{url('addproduct')}}">Add Product</a> -->
  <!-- <a href="{{url('viewproduct')}}">View Products</a> -->
  <!-- <a href="{{url('logout')}}" class="btn btn-primary">Logout</a>
    <a href="{{url('sellerprofile')}}" class="btn btn-warning">My Profile</a> -->



  <div class="container d-flex justify-content-center gap-4 flex-wrap mt-5">

    <div class="card shadow rounded-4" style="width: 18rem;">
      <img src="{{ asset('images/4269930.jpg') }}" class="card-img-top rounded-top-4" alt="..." />
      <div class="card-body text-center">
        <a href="{{ url('viewcategory') }}" class="btn btn-outline-primary">View Category</a>
      </div>
    </div>

    <div class="card shadow rounded-4" style="width: 18rem;">
      <img src="{{ asset('images/9796305.jpg') }}" class="card-img-top rounded-top-4" alt="..." />
      <div class="card-body text-center">
        <a href="{{ url('addproduct') }}" class="btn btn-outline-primary">Add Product</a>
      </div>
    </div>

    <div class="card shadow rounded-4" style="width: 18rem;">
      <img src="{{ asset('images/Untitled-3.jpg') }}" class="card-img-top rounded-top-4" alt="..." />
      <div class="card-body text-center">
        <a href="{{ url('viewproduct') }}" class="btn btn-outline-primary">View Products</a>
      </div>
    </div>

  </div>





</body>

</html>