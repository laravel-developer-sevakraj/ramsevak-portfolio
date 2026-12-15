document.addEventListener("DOMContentLoaded", function () {

    const aboutElements = document.querySelectorAll(
        '.about-section .section-title, .about-section .about-image, .about-section .about-content'
    );

    const observer = new IntersectionObserver((entries) => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {
                entry.target.classList.add('show');
                observer.unobserve(entry.target);
            }

        });

    }, {
        threshold: 0.2
    });

    aboutElements.forEach(element => {
        observer.observe(element);
    });

});



document.addEventListener("DOMContentLoaded", function () {

    const skillsElements = document.querySelectorAll(
        '.skills-section .section-title, .skills-section .skill-card'
    );

    const observer = new IntersectionObserver((entries) => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {
                entry.target.classList.add('show');
                observer.unobserve(entry.target);
            }

        });

    }, {
        threshold: 0.2
    });

    skillsElements.forEach(element => {
        observer.observe(element);
    });

});


document.addEventListener("DOMContentLoaded", function () {

    const serviceElements = document.querySelectorAll(
        '.services-section .section-title, .services-section .service-card'
    );

    const observer = new IntersectionObserver((entries) => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {
                entry.target.classList.add('show');
                observer.unobserve(entry.target);
            }

        });

    }, {
        threshold: 0.2
    });

    serviceElements.forEach(element => {
        observer.observe(element);
    });

});


document.addEventListener("DOMContentLoaded", function () {

    const projectElements = document.querySelectorAll(
        '.projects-section .section-title, .projects-section .project-card'
    );

    const observer = new IntersectionObserver((entries) => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {
                entry.target.classList.add('show');
                observer.unobserve(entry.target);
            }

        });

    }, {
        threshold: 0.2
    });

    projectElements.forEach(element => {
        observer.observe(element);
    });

});



document.addEventListener("DOMContentLoaded", function () {

    const contactElements = document.querySelectorAll(
        '.contact-section .section-title, .contact-section .contact-info, .contact-section .contact-form'
    );

    const observer = new IntersectionObserver((entries) => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {
                entry.target.classList.add('show');
                observer.unobserve(entry.target);
            }

        });

    }, {
        threshold: 0.2
    });

    contactElements.forEach(element => {
        observer.observe(element);
    });

});


// about qualification 


document.addEventListener("DOMContentLoaded", function () {

    const qualificationElements = document.querySelectorAll(
        '.qualification .section-title, .qualification .feature-box'
    );

    const observer = new IntersectionObserver((entries) => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {
                entry.target.classList.add('show');
                observer.unobserve(entry.target);
            }

        });

    }, {
        threshold: 0.2
    });

    qualificationElements.forEach(element => {
        observer.observe(element);
    });

});


// Project Details Scroll Animation Start

document.addEventListener("DOMContentLoaded", function () {

    const elements = document.querySelectorAll(
        '.project-details .project-img, ' +
        '.project-details .project-overview, ' +
        '.project-details .feature-box, ' +
        '.project-details .technology-list, ' +
        '.project-details .project-info-card'
    );

    const observer = new IntersectionObserver((entries) => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {

                entry.target.classList.add('show');

                observer.unobserve(entry.target);

            }

        });

    }, {
        threshold: 0.15
    });

    elements.forEach(element => {
        observer.observe(element);
    });

});

// Project Details Scroll Animation End