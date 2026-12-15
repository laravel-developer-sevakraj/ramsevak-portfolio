<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="bg-light">

<div class="container">

    <div class="row justify-content-center align-items-center vh-100">

        <div class="login row align-items-center shadow rounded-4 bg-white p-0 overflow-hidden">

            <!-- Left Side Image -->
            <div class="col-md-6 p-0">

                <div class="login-image">
                    <img class="w-100" src="{{ asset('images/about-img.jpeg') }}" alt="Ramsevak">
                </div>

            </div>

            <!-- Right Side Form -->
            <div class="col-md-6 p-4 p-lg-5">

                <div class="text-center mb-4">
                    <h3>Admin Login</h3>
                    <p>Welcome Back! Please Login</p>
                </div>

              <form action="{{ route('admin.login.submit') }}" method="POST">
                  @csrf

                  @if(session('error'))
                   <div class="alert alert-danger">
                    {{ session('error') }}
                       </div>
                       @endif

                    <div class="mb-3">
                        <label class="form-label">Email</label>

                        <input type="email" name="email" class="form-control" placeholder="Enter Email">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>

                        <input type="password" name="password" class="form-control" placeholder="Enter Password">
                    </div>

                    <button type="submit" class="btn btn-dark w-100">
                        Login
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>