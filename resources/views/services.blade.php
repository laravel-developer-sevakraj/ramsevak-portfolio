@extends('Homelayout')
@section('body')



<section class="services-section" id="services">

<div class="container">

    <div class="section-title text-center">
        <span>WHAT I DO</span>
        <h2>My <strong>Services</strong></h2>
        <p>Services I provide to my clients</p>
    </div>

    <div class="row g-4">

        <!-- Service 1 -->
        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <i class="bi bi-code-slash"></i>
                <h4>Web Development</h4>
                <p>
                    I create responsive and user-friendly
                    websites using modern web technologies.
                </p>
            </div>
        </div>

        <!-- Service 2 -->
        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <i class="bi bi-window"></i>
                <h4>Frontend Development</h4>
                <p>
                    I build attractive website layouts using
                    HTML, CSS, JavaScript and Bootstrap.
                </p>
            </div>
        </div>

        <!-- Service 3 -->
        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <i class="bi bi-database"></i>
                <h4>Backend Development</h4>
                <p>
                    I develop dynamic web applications using
                    PHP, Laravel and MySQL (MVC).
                </p>
            </div>
        </div>

        <!-- Service 4 -->
        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <i class="bi bi-speedometer2"></i>
                <h4>Admin Dashboard</h4>
                <p>
                    I create admin panels to manage website
                    content and application data.
                </p>
            </div>
        </div>

        <!-- Service 5 -->
        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <i class="bi bi-pencil-square"></i>
                <h4>CRUD Application</h4>
                <p>
                    I develop applications with Create,
                    Read, Update and Delete functionality.
                </p>
            </div>
        </div>

        <!-- Service 6 -->
        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <i class="bi bi-bug"></i>
                <h4>Website Maintenance</h4>
                <p>
                    I help with basic website updates,
                    improvements and bug fixing.
                </p>
            </div>
        </div>

    </div>
</div>
</section> 
@endsection