@extends('parent')

@section('content')

<!-- PAGE HEADER -->
<header class="page-header">
    <div class="container">
        <h1>About Me</h1>
        <p>My background, skills, and professional experience</p>
    </div>
</header>

<!-- ABOUT DETAIL -->
<section class="about-detail">
    <div class="container about-detail-grid">

        <!-- IMAGE -->
        <div class="about-detail-image">
            <img 
                src="{{ asset('images/nisful.png') }}" 
                alt="Nisful Laili"
                class="profile-image"
            >
        </div>

        <!-- CONTENT -->
        <div class="about-detail-content">

            <h2>Hello, I’m <span class="highlight">Nisful Laili</span></h2>
            <h4 class="role">Fullstack Developer</h4>

            <p>
                I am an Associate Degree graduate in
                <strong>Informatics Engineering</strong> from
                <strong>Semarang State Polytechnic (POLINES)</strong>.
                I specialize in developing reliable web systems using
                <strong>Laravel</strong> and mobile applications using
                <strong>Flutter</strong>.
            </p>

            <p>
                I have experience in building RESTful APIs, managing relational databases,
                implementing authentication systems, and designing role-based access control.
            </p>

            <p>
                With additional skills in digital design and copywriting,
                I am able to combine technical functionality with visual clarity
                to deliver_unpackaged applications.
            </p>

            <!-- PERSONAL INFO -->
            <div class="about-info">
                <p><strong>Education:</strong> Associate Degree in Informatics Engineering – POLINES</p>
                <p><strong>Skills:</strong> Laravel, Flutter, REST API, MySQL, PostgreSQL, Git, Digital Design</p>
                <p><strong>Hobby:</strong> Drawing, Writing, Reading</p>
                <p><strong>Address:</strong> Desa Bogem, RT 06 RW 01, Japah, Kabupaten Blora</p>
            </div>

            <br>

            <a href="{{ url('/') }}" class="btn secondary">
                ← Back to Portfolio
            </a>
        </div>
    </div>
</section>

<!-- PROJECT EXPERIENCE -->
<section class="experience-section">
    <div class="container">
        <h2>Project Experience</h2>

        <div class="experience-list">
            @forelse ($myjob as $job)
                <div class="experience-card">

                    <h3>{{ $job->nama_project }}</h3>

                    <p class="experience-meta">
                        <i class="fa-solid fa-calendar"></i>
                        {{ \Carbon\Carbon::parse($job->Start_Date)->format('M Y') }}
                        –
                        {{ $job->End_Date
                            ? \Carbon\Carbon::parse($job->End_Date)->format('M Y')
                            : 'Present'
                        }}
                    </p>

                    <p class="experience-tech">
                        <i class="fa-solid fa-code"></i>
                        {{ strtoupper($job->language) }} · {{ ucfirst($job->framework) }}
                    </p>

                    <p class="experience-desc">
                        {{ $job->description }}
                    </p>

                </div>
            @empty
                <p>No project experience available.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- CTA -->
<section class="about-cta">
    <div class="container cta-center">
        <h2>Let’s work together</h2>
        <p>
            I’m open to collaboration, freelance projects,
            and full-time opportunities.
        </p>
        <br>
        <a href="{{ url('/#contact') }}" class="btn primary">
            Contact Me
        </a>
    </div>
</section>

@endsection
