@extends('Homelayout')

@section('body')

    <section class="hero" id="home">
    <div class="container">
        <div class="row align-items-center">

            <!-- Left Content -->
            <div class="col-lg-7">
                <div class="hero-content">

                    <span class="hero-subtitle">
                        Welcome To My Portfolio
                    </span>

                    <h1>
                        Hi, I'm <span>Ramsevak</span>
                    </h1>

                    <h2>Full Stack Developer</h2>

                    <p>
                        I build responsive websites and 
                        web applications using PHP, Laravel and MySQL.
                    </p>

                    <div class="hero-buttons">
                        <a href="/projects" class="btn btn-info">
                            View My Work
                        </a>

                        <a href="/contact" class="btn btn-outline-light">
                            Contact Me
                        </a>
                    </div>

                </div>
            </div>

            <!-- Right Image -->
            <div class="col-lg-5 text-center">
                <div class="hero-image">
                    <img src="{{ asset('images/about-img.jpeg') }}"
                         alt="Ramsevak">
                </div>
            </div>

        </div>
    </div>
</section>

<!-- hero section end -->


<!-- About Section Start -->

<section class="about-section" id="about">     
    <div class="container">

    <div class="section-title text-center">
        <span>GET TO KNOW ME</span>
        <h2>About <strong>Me</strong></h2>
    </div>

    <div class="row align-items-center">

        <div class="col-lg-5 text-center">
            <div class="about-image">
                <img src="{{ asset('images/about-img.jpeg') }}" alt="Ramsevak">
            </div>
        </div>

        <div class="col-lg-7">
            <div class="about-content">

                <h3>I'm Ramsevak</h3>

                <h4>Full Stack Developer</h4>

                <p>
                    I am a passionate web developer interested in
                    building modern and dynamic websites.
                    I have knowledge of PHP, Laravel, MySQL,
                    HTML, CSS, JavaScript and Bootstrap.
                </p>

                <p>
                    I enjoy learning new technologies and creating
                    practical web applications with clean and
                    user-friendly designs.
                </p>

                <div class="about-info">
                    <div><strong>Name:</strong> Ramsevak</div>
                    <div><strong>Profession:</strong>Full Stack Developer</div>
                    <div><strong>Skills:</strong>  HTML, CSS, JS, PHP, Laravel, MySQL</div>
                    <div><strong>Location:</strong> India</div>
                </div>

                <a href="/contact" class="btn btn-info mt-4">
                    Hire Me
                </a>

            </div>
        </div>

    </div>
</div>
</section> 
<!-- About Section End -->

<!-- Skills Section Start -->
<section class="skills-section" id="skills">

    <div class="container">

        <div class="section-title text-center">
            <span>MY EXPERTISE</span>
            <h2>My <strong>Skills</strong></h2>
            <p>Technologies I work with</p>
        </div>

        <div class="row g-4">

            <!-- HTML -->
            <div class="col-lg-4 col-md-6">
                <div class="skill-card">
                    <i class="bi bi-filetype-html"></i>
                    <h4>HTML5</h4>
                    <p>Web Page Structure</p>
                    <div class="progress">
                        <div class="progress-bar" style="width: 85%"></div>
                    </div>
                </div>
            </div>

            <!-- CSS -->
            <div class="col-lg-4 col-md-6">
                <div class="skill-card">
                    <i class="bi bi-filetype-css"></i>
                    <h4>CSS3</h4>
                    <p>Web Page Styling</p>
                    <div class="progress">
                        <div class="progress-bar" style="width: 80%"></div>
                    </div>
                </div>
            </div>

            <!-- JavaScript -->
            <div class="col-lg-4 col-md-6">
                <div class="skill-card">
                    <i class="bi bi-filetype-js"></i>
                    <h4>JavaScript</h4>
                    <p>Dynamic Functionality</p>
                    <div class="progress">
                        <div class="progress-bar" style="width: 70%"></div>
                    </div>
                </div>
            </div>

            <!-- Bootstrap -->
            <div class="col-lg-4 col-md-6">
                <div class="skill-card">
                    <i class="bi bi-bootstrap"></i>
                    <h4>Bootstrap</h4>
                    <p>Responsive Design</p>
                    <div class="progress">
                        <div class="progress-bar" style="width: 80%"></div>
                    </div>
                </div>
            </div>

            <!-- PHP -->
            <div class="col-lg-4 col-md-6">
                <div class="skill-card">
                    <i class="bi bi-filetype-php"></i>
                    <h4>PHP</h4>
                    <p>Backend Development</p>
                    <div class="progress">
                        <div class="progress-bar" style="width: 75%"></div>
                    </div>
                </div>
            </div>

            <!-- Laravel -->
            <div class="col-lg-4 col-md-6">
                <div class="skill-card">
                    <i class="bi bi-code-slash"></i>
                    <h4>Laravel</h4>
                    <p>PHP Framework</p>
                    <div class="progress">
                        <div class="progress-bar" style="width: 70%"></div>
                    </div>
                </div>
            </div>

            <!-- MySQL -->
            <div class="col-lg-4 col-md-6">
                <div class="skill-card">
                    <i class="bi bi-database"></i>
                    <h4>MySQL</h4>
                    <p>Database Management</p>
                    <div class="progress">
                        <div class="progress-bar" style="width: 70%"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</section>
<!-- Skills Section End -->


<!-- Services Section Start -->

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
                    I develop  web applications using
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
                   I create dynamic admin panels to manage website content and view all application data.
                </p>
            </div>
        </div>

        <!-- Service 5 -->
        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <i class="bi bi-pencil-square"></i>
                <h4>CRUD Application</h4>
                <p>
                   I develop CRUD functionality to create, read,
                  update and delete data using PHP, Laravel and MySQL.
                </p>
            </div>
        </div>

        <!-- Service 6 -->
        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <i class="bi bi-bug"></i>
                <h4>Responsive Website</h4>
                <p>     I create responsive websites that work smoothly on mobile, 
                        tablet and desktop devices with a user-friendly layout. 
                    </p>

            </div>
        </div>

         <!-- Service 7--->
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

<!-- Services Section End -->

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
                            <span>CSS</span>
                            <span>JAVASCRIPT</span>
                             <span>Bootstrap</span>
                             <span>Laravel</span>
                            <span>PHP</span>
                            <span>MySQL</span>
                        </div>

                        <a href="/project/cambridge" class="project-btn">
                            View Project <i class="bi bi-arrow-right"></i>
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
                            <span>CSS</span>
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
                            <span>CSS</span>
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
                            <span>CSS</span>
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
                            <span>CSS</span>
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

<!-- contact -->

<section id="contact" class="contact-section">
    <div class="container">

        <div class="section-title">
            <h2>Contact Me</h2>
            <p>Have a project in mind? Let's work together.</p>
        </div>

        <div class="row">

            <!-- Contact Details -->
            <div class="col-md-5">
                <div class="contact-info">
                    <h3>Let's Talk</h3>
                    <p>I'm available for Laravel and Web Development projects.</p>

                    <div class="contact-item">
                        <i class="bi bi-envelope"></i>
                        <span>rajsevak9@gmail.com</span>
                    </div>

                    <div class="contact-item">
                       <i class="bi bi-telephone"></i>
                        <span>7081851636</span>
                    </div>

                    <div class="contact-item">
                        <i class="bi bi-geo-alt"></i>
                        <span>Ghazipur, Uttar Pradesh</span>
                    </div>

                    <div class="contact-item">
                       <i class="bi bi-github"></i>
                        <span><a class="text-decoration-none text-white" href="https://github.com/laravel-developer-sevakraj"> github</a></span>
                    </div>

                    <div class="contact-item">
                        <i class="bi bi-code-slash"></i>
                        <span>Full Stack Developer</span>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-md-7">
                <div class="contact-form">
                    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                       @endif
                         <form action="{{ route('contact.store') }}" method="POST">
                           @csrf

                      <input type="text"
                        name="name"
                      class="form-control mb-3"
                      placeholder="Your Name"
                       value="{{ old('name') }}"
                       required>

                     <input type="email"
                     name="email"
                     class="form-control mb-3"
                     placeholder="Your Email"
                     value="{{ old('email') }}"
                      required>

                    <input type="text"
                   name="phone"
                     class="form-control mb-3"
                     placeholder="Your Phone"
                      value="{{ old('phone') }}"
                        required>

                      <textarea name="message"
                       class="form-control mb-3"
                          rows="5"
                         placeholder="Your Message">{{ old('message') }}</textarea>

                       <button type="submit" class="btn btn-primary">
                            Send Message
                              </button>
                                </form>
                                   </div>
                                    </div>

                                        </div>
                                           </div>
                                      </section>




@endsection