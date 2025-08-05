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

<body style="background-color: #f0ecec; font-family: 'Lexend', sans-serif;">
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


    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow p-4 text-center" style="border-radius: 12px;">
                    <h4 class="mb-4 fw-bold">Categories</h4>

                    <table class="table fs-5">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Category</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($res as $ress)
                            <tr>
                                <td>{{ $ress->id }}</td>
                                <td>{{ $ress->category }}</td>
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