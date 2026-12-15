@extends('Homelayout')

@section('body')

<section class="project-details py-4">
    <div class="container">

        <!-- Project Header
        <div class="text-center">
            <h1 class="mt-2">Cambridge PROJECT DETAILS</h1>
            <p class="text-muted">
                A Dynamic School Website Developed Using PHP & Laravel
            </p>
        </div> -->

        <!-- Main Project Image -->
        <div class="project-img mb-5">
            <img src="{{ asset('images/cambridge-img.jpg') }}"
                 alt="Cambridge School Website Preview"
                 class="img-fluid">
        </div>

        <div class="row g-5">

            <!-- Left Content -->
            <div class="col-lg-8">

                <h3>Project Overview</h3>

                <p>
                    Cambridge School is a demo school management website
                    developed using PHP and Laravel. The website includes
                    a dynamic admin panel that allows administrators to
                    manage website content and contact information.
                </p>

                <p>
                    The main purpose of this project is to demonstrate
                    backend development, database management and CRUD
                    functionality using Laravel.
                </p>

                <!-- Features -->
                <h3 class="mt-5">Key Features</h3>

                <div class="row g-3 mt-2">

                    <div class="col-md-6">
                        <div class="feature-box p-3">
                            <h5>Admin Login</h5>
                            <p>Secure admin authentication system.</p>
                        </div> 


           
                    </div>

                    <div class="col-md-6">
                        <div class="feature-box p-3 ">
                            <h5>Admin Dashboard</h5>
                            <p>Manage website data from one dashboard.</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-box p-3 ">
                            <h5>Contact Management</h5>
                            <p>View and manage submitted contact details.</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-box p-3 ">
                            <h5>CRUD Operations</h5>
                            <p>Create, Read, Update and Delete records.</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-box p-3">
                            <h5>Database Integration</h5>
                            <p>Store and retrieve data using MySQL.</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-box p-3 ">
                            <h5>Dynamic Website</h5>
                            <p>Manage website information through admin panel.</p>
                        </div>
                    </div>

                </div>

                <!-- Technologies -->
                <h3 class="mt-5">Technologies Used</h3>

                <div class="technology-list mt-3">
                    <span>PHP</span>
                    <span>Laravel</span>
                    <span>MySQL</span>
                    <span>HTML</span>
                    <span>CSS</span>
                    <span>Bootstrap</span>
                    <span>JavaScript</span>
                </div>

                <!-- Development Process -->
                <h3 class="mt-5">Development Process</h3>

                <p>
                    I developed the frontend layout and integrated it
                    with Laravel backend functionality. Routes,
                    controllers, models and database migrations were
                    used to manage application data.
                </p>

                <p>
                    The admin panel handles contact records and
                    provides CRUD functionality for managing data.
                </p>

            </div>

            <!-- Right Sidebar -->
            <div class="col-lg-4">

                <div class="project-info-card p-4 ">

                    <h4 class="mb-4">Project Information</h4>

                    <p><strong>Project Name:</strong><br>
                        Cambridge School
                    </p>

                    <hr>

                    <p><strong>Category:</strong><br>
                        Web Development
                    </p>

                    <hr>

                    <p><strong>Backend:</strong><br>
                        PHP, Laravel
                    </p>

                    <hr>

                    <p><strong>Frontend:</strong><br>
                        HTML, CSS, Bootstrap, JavaScript
                    </p>

                    <hr>

                    <p><strong>Database:</strong><br>
                        MySQL
                    </p>

                    <hr>

                    <p><strong>Project Type:</strong><br>
                        Demo Project
                    </p>

                    
                    <a href="https://github.com/laravel-developer-sevakraj/cambridge-school" class="btn btn-info w-100">
                        GitHub Source Code
                    </a>

                </div>

            </div>

        </div>

        <!-- Back Button -->
        <div class="text-center mt-5">
            <a href="/projects" class="btn btn-outline-info px-4">
                ← Back to Projects
            </a>
        </div>

    </div>
</section>

@endsection