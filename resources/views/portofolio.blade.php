@extends('parent')

@section('content')
    <header class="site-header">
        <div class="container header-wrapper">
            <!-- LEFT : LOGO -->
            <div class="logo">NISFUL LAILI</div>
            <img src="{{ asset('images/logo.jpg') }}" alt="Nisful Laili" style="height: 40px; border-radius: 50%;">

            <!-- RIGHT : NAV -->
            <nav class="nav-menu">
                <a href="#about">About</a>
                <a href="#projects">Projects</a>
                <a href="#contact">Contact</a>
            </nav>
        </div>
    </header>

    <section class="hero clean-hero">
        <div class="container hero-center">
            <h1>
                Fullstack Developer<br>
                <span>Laravel & Flutter</span>
            </h1>
            <p>
                Building scalable web systems and efficient mobile applications
                with clean architecture and maintainable code.
            </p>
            <br>
            <a href="#projects" class="btn primary">View My Projects</a>
        </div>
    </section>

    <!-- ABOUT -->
    <section id="about" class="about-modern">
        <div class="container about-wrapper">

            <!-- LEFT : TEXT -->
            <div class="about-text" style="margin-left: 50px;">
                <span class="about-label">About Me</span>

                <h1>
                    I’m <span class="highlight">Nisful Laili</span>
                </h1>

                <h3 class="about-role">Fullstack Developer</h3>

                <p>I’m <strong>Nisful Laili</strong>, an Informatics Engineering graduate from Semarang State Polytechnic
                    (POLINES). I specialize in <strong>Laravel</strong> for web systems and <strong>Flutter</strong> for
                    mobile
                    applications.
                </p>
                <br>
                <p> I enjoy building REST APIs, managing databases, and designing systems that are both functional and
                    user-friendly. </p>
                <br>

                <a href="{{ route('about-me') }}" class="btn secondary">
                    More About Me →
                </a>
            </div>

            <!-- RIGHT : IMAGE -->
            <div class="about-photo">
                <img src="{{ asset('images/me.jpg') }}" alt="Nisful Laili">
            </div>

        </div>
    </section>


    <!-- PROJECTS -->
    <section id="projects" class="projects-section">
        <div class="container">
            <h2>Projects & Professional Experience</h2>

            <div class="projects-grid">

                <!-- MULTI REVA PARAMA -->
                <div class="project-card">
                    <img src="{{ asset('images/mrp.jpg') }}" alt="Multi Reva Parama">

                    <div class="project-content">
                        <h3>Multi Reva Parama</h3>
                        <p class="project-role">
                            Fullstack Developer (Web & Mobile) · Indonesia
                        </p>

                        <p class="tech">
                            Laravel · Flutter · Vue.js · JavaScript · Bootstrap · MySQL
                        </p>

                        <ul class="project-list">
                            <li>Developed and maintained web and mobile applications using Laravel (Backend) and Flutter
                                (Mobile).</li>
                            <li>Implemented modern front-end interfaces using Vue.js, JavaScript, and Bootstrap.</li>
                            <li>Built internal systems for Purchasing, Finance, and PED departments.</li>
                            <li>Developed appointment systems with barcode scanning for scheduling and verification.</li>
                            <li>Optimized document management using barcode integration to improve accuracy and efficiency.
                            </li>
                            <li>Automated manual workflows to reduce operational bottlenecks.</li>
                            <li>Performed debugging, system maintenance, and feature enhancements based on user feedback.
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- IDEV -->
                <div class="project-card">
                    <img src="{{ asset('images/idev.jpg') }}" alt="iDev Project">

                    <div class="project-content">
                        <h3>iDev</h3>
                        <p class="project-role">
                            Backend Developer · Indonesia
                        </p>

                        <p class="tech">
                            Laravel · REST API · MySQL
                        </p>

                        <ul class="project-list">
                            <li>Developed SKAUM (Sistem Administrasi Umum) for school land registration across Indonesia.
                            </li>
                            <li>Designed backend services for land data management, ownership records, and reporting.</li>
                            <li>Built inventory management systems including stock tracking, purchasing, issuance, and
                                payments.</li>
                            <li>Ensured data consistency and system reliability through validation and optimization.</li>
                            <li>Collaborated with frontend teams to integrate APIs and support system scalability.</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- CONTACT -->
    <footer id="contact" class="footer">
        <div class="container contact-center" style="padding-bottom: 10 px;">
            <h2>Contact Me</h2>
            <br>

            <div class="contact-items">
                <div class="contact-item">
                    <i class="fa-solid fa-envelope"></i>
                    <a href="mailto:nisfullaili793@gmail.com">nisfullaili793@gmail.com</a>
                </div>

                <div class="contact-item">
                    <i class="fa-solid fa-phone"></i>
                    <a href="tel:+6281225552197">+62 812-2555-2197</a>
                </div>

                <div class="contact-item">
                    <i class="fa-brands fa-linkedin"></i>
                    <a href="https://www.linkedin.com/in/nisful-laili-61b613271/" target="_blank">
                        LinkedIn Profile
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            © {{ date('Y') }} Nisful Laili — Fullstack Developer
        </div>
    </footer>
@endsection
