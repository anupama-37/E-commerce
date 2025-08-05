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

<body  style="background-color: #f0ecec; font-family: 'Lexend', sans-serif;">

    <nav class="navbar shadow px-4 sticky-top" style="background-color: #091D33; color: white;">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <!-- <h1 class="navbar-brand m-0 fw-bold text-light" style="font-family: 'Great Vibes', cursive;">Shopzia</h1> -->
      <a href="{{url('sellerdb')}}" class="navbar-brand m-0 fw-bold text-light" style="font-family: 'Great Vibes', cursive;"><img src="{{ asset('images/gift-bag.png') }}" alt="Logo" style="height: 35px;" class="me-2">Shopzia</a>
      <div class="d-flex align-items-center gap-3">

        <a href="{{ url('logout') }}" class="text-light text-decoration-none">Logout</a>

        <a href="{{ url('sellerprofile') }}"><i class="bi bi-person-fill text-light" style="font-size: 30px;"></i></a>
      </div>
    </div>
  </nav>

    <!-- <h1>Products</h1> -->
    <div class="container py-4 d-flex justify-content-center">
        <div class="col-12 col-md-10 col-lg-9">
            <div class="card shadow rounded-4 p-3" style="border-radius: 12px;">
                <div class="table-responsive">
                    <table class="table table-hover table-borderless border-bottom align-middle mb-0">
                        <thead class="table-light border-bottom">
                            <tr>
                                <th>Id</th>
                                <th>Sid</th>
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
                            <tr>
                                <td>{{$ress->id}}</td>
                                <td>{{$ress->sid}}</td>
                                <td>{{$ress->product}}</td>
                                <td>₹{{$ress->price}}</td>
                                <td>{{$ress->description}}</td>
                                <td>{{$ress->categoryname}}</td>
                                <td>{{$ress->nos}}</td>
                                <td><img src="{{url('images/',$ress->cover)}}" alt="" width="100"></td>
                                <td><a href="{{url('prodedit',[$ress->id])}}" class="btn btn-success rounded-pill">Edit</a></td>
                                <td><a href="{{url('deleprod',[$ress->id])}}" class="btn btn-danger rounded-pill">Delete</a></td>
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