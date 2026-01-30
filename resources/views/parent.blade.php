<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Fullstack Developer | Laravel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #0f0f0f;
            color: #f5f5f5;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* NAVBAR */
        header {
            position: absolute;
            top: 0;
            width: 100%;
            padding: 24px 80px;
            display: flex;
            justify-content: space-between;
            z-index: 10;
            font-size: 14px;
            letter-spacing: 2px;
        }

        header nav a {
            margin-left: 32px;
            opacity: .8;
        }

        header nav a:hover {
            opacity: 1;
        }

        /* HERO */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;

            background:
                linear-gradient(rgba(0, 0, 0, .6), rgba(0, 0, 0, .6)),
                url('{{ asset('images/background.jpg') }}') center center / cover no-repeat;
        }


        .hero-content {
            max-width: 720px;
        }

        .hero h1 {
            font-size: 64px;
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 24px;
        }

        .hero-content p {
            font-size: 18px;
            opacity: .85;
            margin-bottom: 32px;
        }

        .btn {
            display: inline-block;
            padding: 14px 28px;
            background: #ffffff;
            color: #000;
            border-radius: 40px;
            font-weight: 600;
        }

        /* SECTION */
        section {
            padding: 120px 80px;
        }

        section h2 {
            font-size: 40px;
            margin-bottom: 32px;
        }

        /* ABOUT */
        .about p {
            max-width: 800px;
            font-size: 18px;
            line-height: 1.8;
            opacity: .85;
        }

        /* SKILLS */
        .skills {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 24px;
        }

        .skill-box {
            background: #181818;
            padding: 24px;
            border-radius: 16px;
        }

        .skill-box h3 {
            margin-bottom: 12px;
        }

        /* PROJECTS */
        .projects {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 32px;
        }

        .project-card {
            background: #181818;
            border-radius: 20px;
            overflow: hidden;
        }

        .project-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .project-card div {
            padding: 24px;
        }

        .project-role {
            font-size: 14px;
            color: #666;
            margin-bottom: 6px;
        }

        .project-list {
            margin-top: 12px;
            padding-left: 18px;
        }

        .project-list li {
            margin-bottom: 6px;
            line-height: 1.6;
        }


        /* FOOTER */
        footer {
            padding: 40px 80px;
            border-top: 1px solid #222;
            opacity: .6;
        }

        .profile-image {
            width: 200px;
            height: 300px;
            border-radius: 50%;
            object-fit: cover;
        }

        .hero-center {
            text-align: center;
            max-width: 700px;
            margin: auto;
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
        }

        .project-card img {
            width: 100%;
            border-radius: 12px;
        }

        .contact-center {
            text-align: center;
        }

        .contact-items {
            display: flex;
            justify-content: center;
            gap: 32px;
            flex-wrap: wrap;
        }

        .contact-item i {
            font-size: 20px;
            margin-right: 8px;
        }

        .site-header {
            background: #0f0f0f;
            padding: 20px 0;
        }

        .header-wrapper {
            display: flex;
            justify-content: space-between;
            /* PENTING */
            align-items: center;
        }

        .logo {
            font-size: 22px;
            font-weight: 700;
            color: #fff;
        }

        .nav-menu {
            display: flex;
            gap: 30px;
        }

        .nav-menu a {
            color: #ccc;
            text-decoration: none;
            font-weight: 500;
        }

        .nav-menu a:hover {
            color: #7c5cff;
        }

        .about-modern {
            background: #0f0f0f;
            color: #fff;
            padding: 100px 0;
        }

        .about-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 60px;
        }

        .about-text {
            flex: 1;
        }

        .about-label {
            color: #aaa;
            font-size: 14px;
            letter-spacing: 1px;
        }

        .about-text h1 {
            font-size: 42px;
            margin: 10px 0;
        }

        .highlight {
            color: #7c5cff;
        }

        .about-role {
            color: #ccc;
            font-size: 20px;
            margin-bottom: 20px;
        }

        .about-text p {
            color: #bdbdbd;
            line-height: 1.7;
            max-width: 520px;
        }

        /* IMAGE */
        .about-photo {
            flex: 1;
            display: flex;
            justify-content: center;
        }

        .about-photo img {
            width: 400px;
            height: 700px;
            object-fit: cover;
            border-radius: 160px;
            /* OVAL */
            box-shadow: 0 20px 50px rgba(0, 0, 0, .6);
        }

        .about-info {
            margin-top: 24px;
            padding: 20px;
            background: #f9fafb;
            border-left: 4px solid #4f46e5;
            border-radius: 8px;
        }

        .about-info p {
            margin: 8px 0;
            font-size: 15px;
            line-height: 1.6;
            color: #1f2937;
        }

        .about-info strong {
            color: #111827;
        }




        /* RESPONSIVE */
        @media (max-width: 900px) {
            .about-wrapper {
                flex-direction: column-reverse;
                text-align: center;
            }

            .about-text p {
                margin: auto;
            }
        }


        @media(max-width: 768px) {

            header,
            .hero,
            section,
            footer {
                padding: 24px;
            }

            .hero h1 {
                font-size: 42px;
            }
        }
    </style>
    @yield('css')
</head>

<body>

    {{-- CONTENT --}}
    @yield('content')

    {{-- JS --}}
    @yield('js')
</body>

</html>
