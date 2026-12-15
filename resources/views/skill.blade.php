@extends('Homelayout')
@section('body')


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
@endsection