<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio  Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
     <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

<div class="admin-wrapper">

    <!-- Sidebar -->
    <aside class="sidebar">

        <h4 class="logo">Portfolio Admin</h4>

        <ul class="sidebar-menu">

         <li><a href="/admin/dashboard"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li><a href="/admin/contacts"><i class="bi bi-envelope"></i> Contacts</a></li>
             <li><a href="/"><i class="bi bi-house-door"></i> Home</a></li>
             <li>
            <form action="{{ route('admin.logout') }}" method="POST">
              @csrf
             <button type="submit" class="logout-btn btn ">
                 <i class="bi bi-box-arrow-right"></i> Logout
                   </button>
                     </form>
                      </li>
                   </ul>

                     </aside>

    <!-- Main Content -->
    <main class="main-content">

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg bg-white shadow-sm px-4">

            <h5 class="mb-0">Dashboard</h5>

            <div class="ms-auto">
                <span>Welcome, {{ session('admin_name') }}</span>
            </div>

        </nav>
@yield('body')


    </main>

</div>

</body>
</html>