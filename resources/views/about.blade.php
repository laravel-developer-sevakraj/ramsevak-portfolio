@extends('Homelayout')
@section('body')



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

                <a href="#contact" class="btn btn-info mt-4">
                    Contact Me
                </a>

            </div>
        </div>

    </div>
</div>
</section> 
<!-- About Section End -->

<section id="qualification" class="qualification section">

    <div class="container section-title">
        <h2>Qualification</h2>
        <p>My Educational Background</p>
    </div>

    <div class="container">
        <div class="row">

            <div class="col-lg-6">
                <div class="feature-box p-3">
                    <h4>Bachelor of Arts (B.A.)</h4>
                    <h5>2025 - Present</h5>
                    <p>Veer Bahadur Singh Purvanchal University</p>
                    <p>Currently pursuing Bachelor of Arts.</p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="feature-box p-3">
                    <h4>12th – Science (PCB)</h4>
                    <h5>2025</h5>
                    <p>Senior Secondary Education</p>
                    <p>Completed 12th with Physics, Chemistry and Biology.</p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="feature-box p-3">
                    <h4>ITI – Fitter</h4>
                    <h5>Completed</h5>
                    <p>Industrial Training Institute</p>
                    <p>Completed vocational training in Fitter trade.</p>
                </div>
            </div>

        </div>
    </div>

</section>
@endsection