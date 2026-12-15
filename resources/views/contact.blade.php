@extends('Homelayout')
@section('body')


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
                        <i class="bi bi-geo-alt"></i>
                        <span>Ghazipur, Uttar Pradesh</span>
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