<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gift-bag_5068826.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('bootstrap-5.0.2-dist/css/bootstrap.min.css')}}">
    <style>
        body{
            font-family: 'Lexend', sans-serif;
            background-color: #f0ecec;
        }
    </style>
</head>
<body>  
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
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-lg rounded-4" style="border-radius: 12px;">
                    <div class="card-body p-4 text-center">
    <form action="{{url('produpdate',[$res->id])}}" method="post" enctype="multipart/form-data">
        @csrf 
        <div class="mb-3 text-start">
        <label for="form-label">Product</label>
        <input type="text" name="productname" id="productname" value="{{$res->productname}}" class="form-control">
        </div>

        <div class="mb-3 text-start">
        <label for="form-label">Price</label>
        <input type="text" name="price" id="price" value="{{$res->price}}" class="form-control">
        </div>

        <div class="mb-3 text-start">
        <label for="form-label">Description</label>
        <input type="text" name="description" id="description" value="{{$res->description}}" class="form-control">
        </div>

        <div class="mb-3 text-start">
        <!-- <input type="text" name="category" id="category" value="{{$res->category}}" class="form-control"> -->
         <label for="form-label">Category</label>
        <select name="category" id="category" class="form-control">
    @foreach($cat as $catname)
        <option value="{{ $catname->id }}">{{ $catname->category }}</option>
    @endforeach
        </select>
        </div>

        <div class="mb-3 text-start">
        <label for="form-label">Nos</label>
        <input type="text" name="nos" id="nos" value="{{$res->nos}}" class="form-control">
        </div>

        <div class="mb-3 text-start">
        <!-- <label for="form-label">Cover</label> -->
        <img src="{{ url('images/'.$res->cover) }}" alt="" width="100">
        <input type="file" name="cover" id="cover" class="form-control">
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