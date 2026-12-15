@extends('Homelayout')
@section('body')

<!-- Projects Section Start -->
<section class="projects-section" id="projects">

    <div class="container">

        <div class="section-title text-center">
            <span>MY RECENT WORK</span>
            <h2>My <strong>Projects</strong></h2>
            <p>Some of my recent development work</p>
        </div>

        <div class="row g-4">

            <!-- Project 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="project-card">

                  

                    <div class="project-content">
                        <h4>Cambridge School</h4>

                        <p>
                            A school management demo website with
                            admin login and contact management  (CRUD)  system.
                        </p>

                        <div class="project-tech">
                            <span>Html</span>
                            <span>Css</span>
                            <span>JAVASCRIPT</span>
                             <span>Bootstrap</span>
                             <span>Laravel</span>
                            <span>PHP</span>
                            <span>MySQL</span>
                        </div>

                        <a href="/project/cambridge" class="project-btn">
                            View  project<i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                </div>
            </div>

            <!-- Project 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="project-card">


                    <div class="project-content">
                        <h4>Lateef Hospital</h4>

                        <p>
                            A hospital management demo website with admin panel,
                            Contact Management (CRUD)  system.
                        </p>

                        <div class="project-tech">
                             <span>Html</span>
                            <span>Css</span>
                            <span>JAVASCRIPT</span>
                             <span>Bootstrap</span>
                             <span>Laravel</span>
                            <span>PHP</span>
                            <span>MySQL</span>
                        </div>

                        <a href="/project/hospital" class="project-btn">
                            View Project <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                </div>
            </div>

            <!-- Project 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="project-card">

                    

                    <div class="project-content">
                        <h4>Personal Portfolio</h4>

                        <p>
                            A responsive personal portfolio website
                            to showcase my skills and development work.
                        </p>

                        <div class="project-tech">
                             <span>Html</span>
                            <span>Css</span>
                            <span>JAVASCRIPT</span>
                             <span>Bootstrap</span>
                             <span>Laravel</span>
                            <span>PHP</span>
                            <span>MySQL</span>
                        </div>

                        <a href="#" class="project-btn">
                            View Project <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                </div>
            </div>

             <!-- Project 4-->
            <div class="col-lg-4 col-md-6">
                <div class="project-card">


                    <div class="project-content">
                        <h4>Restaurent</h4>

                        <p>
                            A Restaurent management demo website with admin panel,
                           Booking data and Contact Management (CRUD)  system.
                        </p>

                        <div class="project-tech">
                            <span>Html</span>
                            <span>Css</span>
                            <span>JAVASCRIPT</span>
                             <span>Bootstrap</span>
                             <span>Laravel</span>
                            <span>PHP</span>
                            <span>MySQL</span>
                        </div>

                        <a href="/project/restaurant" class="project-btn">
                            View Project <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                </div>
            </div>

             <!-- Project 5 -->
            <div class="col-lg-4 col-md-6">
                <div class="project-card">

                    <div class="project-content">
                        <h4>Agriculture</h4>

                        <p>
                            A Agriculture management demo website with admin panel,
                            Contact Management (CRUD)  system.
                        </p>

                        <div class="project-tech">
                            <span>Html</span>
                            <span>Css</span>
                            <span>JAVASCRIPT</span>
                             <span>Bootstrap</span>
                             <span>Laravel</span>
                            <span>PHP</span>
                            <span>MySQL</span>
                        </div>

                        <a href="/project/agriculture" class="project-btn">
                            View Project <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>

</section>
<!-- Projects Section End -->

@endsection