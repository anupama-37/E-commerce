<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gift-bag_5068826.png') }}">
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
<style>
     body {
            font-family: 'Lexend', sans-serif;
        }
</style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center pt-5" >
        <div class="card shadow p-4" style="width: 500px;">
            <h3 class="text-center mb-4">Reset Your Password</h3>

            <form action="{{ url('reset') }}" method="post">
                @csrf

                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter Your New Password">
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="confirmpassword" class="form-control" placeholder="Enter Your Confirm Password">
                </div>

                <div class="d-flex justify-content-center">
                    <button class="btn btn-success">Confirm</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
