<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="./images/logo2.png" type="image/x-icon">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('/css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/nav.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/footer.css') }}">

    <title>@yield('title')</title>
    @yield('head')

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #FF6B9D;
            --secondary-color: #FFB6C1;
            --dark-pink: #C71585;
            --light-pink: #FFF0F5;
            --white: #FFFFFF;
            --text-color: #333333;
            --light-gray: #F8F9FA;
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body, html {
            width: 100%;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            color: var(--text-color);
            background-color: var(--light-gray);
            line-height: 1.6;
            display: flex;
            flex-direction: column;
        }
        .circular-image {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa; /* Fallback color */
        }

        .circular-image a {
            display: block;
            width: 100%;
            height: 100%;
        }

        .circular-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }
        /* Header Styles */
        header {
            background: linear-gradient(135deg, var(--primary-color), var(--dark-pink)) !important;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 100%;
        }
        
        .header-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            width: 100%;
        }
        
        .logo h1 {
            color: var(--white);
            font-weight: 700;
            font-size: 1.8rem;
            margin-left: 1rem;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
        }
        
        .logo img {
            height: 50px;
            transition: var(--transition);
        }
        
        .logo:hover img {
            transform: rotate(-10deg);
        }
        
        /* Login/Signup Buttons */
        .login-btn a {
            color: var(--white);
            margin: 0 10px;
            padding: 8px 20px;
            border-radius: 30px;
            transition: var(--transition);
            font-weight: 500;
            text-decoration: none;
        }
        
        .login-btn a.btn-outline-light {
            border: 2px solid var(--white);
        }
        
        .login-btn a.btn-light {
            background-color: var(--white);
            color: var(--primary-color);
        }
        
        .login-btn a:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        /* Profile Image */
        .circular-image {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid var(--white);
            transition: var(--transition);
            margin-left: 15px;
        }
        
        .circular-image:hover {
            transform: scale(1.1);
            box-shadow: 0 0 15px rgba(255,255,255,0.7);
        }
        
        .circular-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        /* Navigation */
        nav.navbar {
            background-color: var(--white);
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            padding: 0;
            width: 100%;
        }
        
        .navbar-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            width: 100%;
        }
        
        .nav-item {
            margin: 0 5px;
        }
        
        .nav-link {
            color: var(--text-color);
            font-weight: 600;
            padding: 12px 20px !important;
            transition: var(--transition);
            position: relative;
            font-size: 1.1rem;
        }
        
        .nav-link.active, .nav-link:hover {
            color: var(--primary-color);
        }
        
        .nav-link.active:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 20px;
            width: calc(100% - 40px);
            height: 3px;
            background: var(--primary-color);
            border-radius: 3px 3px 0 0;
        }
        
        /* Dropdown Menu */
        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            border-radius: 10px;
            padding: 15px;
            margin-top: 5px;
        }
        
        .dropdown-item {
            padding: 8px 15px;
            border-radius: 5px;
            transition: var(--transition);
            font-weight: 500;
        }
        
        .dropdown-item:hover {
            background-color: var(--light-pink);
            color: var(--primary-color);
            transform: translateX(5px);
        }
        
        /* Main Content */
        main {
            flex: 1;
            width: 100%;
            overflow-x: hidden;
        }
        
        /* Footer */
        footer {
            background: linear-gradient(135deg, var(--dark-pink), var(--primary-pink)) !important;
            color: white !important;
            padding: 4rem 0 0;
            margin-top: auto;
            width: 100%;
        }
        
        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .footer-logo {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        
        .footer-logo img {
            height: 80px;
            margin-bottom: 1rem;
        }
        
        .footer-logo h3 {
            color: white;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .footer-logo p {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
        }
        
        .footer-links h4 {
            color: white;
            font-weight: 600;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer-links h4::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--secondary-pink);
        }
        
        .footer-links ul {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 0.8rem;
        }
        
        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }
        
        .footer-links a:hover {
            color: white;
            transform: translateX(5px);
        }
        
        .footer-links i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        
        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            background-color: var(--secondary-pink);
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            background-color: rgba(0, 0, 0, 0.1);
            padding: 1.5rem 0;
            text-align: center;
        }
        
        .footer-bottom p {
            margin: 0;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .footer-grid {
                grid-template-columns: 1fr;
            }
            
            .footer-logo {
                align-items: center;
                text-align: center;
            }
            
            .footer-links {
                text-align: center;
            }
            
            .footer-links h4::after {
                left: 50%;
                transform: translateX(-50%);
            }
            
            .footer-links a {
                justify-content: center;
            }
            
            .social-links {
                justify-content: center;
            }
        }
        
        /* Responsive Adjustments */
        @media (max-width: 1200px) {
            .header-container, .navbar-container, .footer-container {
                padding: 0 1.5rem;
            }
        }
        
        @media (max-width: 992px) {
            .nav-link {
                padding: 10px 15px !important;
            }
            
            .nav-link.active:after {
                display: none;
            }
            
            .navbar-nav {
                padding: 1rem 0;
            }
            
            .nav-item {
                margin: 5px 0;
            }
            
            .footer-container {
                padding: 2rem 1.5rem;
            }
        }
        .profile-container {
            width: 60px;
            height: 60px;
            position: relative;
        }

        .profile-link {
            display: block;
            width: 100%;
            height: 100%;
        }

        .profile-image-wrapper {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid #FF6B9D;
            box-shadow: 0 3px 10px rgba(199, 21, 133, 0.2);
            transition: all 0.3s ease;
        }

        .profile-image-wrapper:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(199, 21, 133, 0.3);
        }

        .profile-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
            transform: scale(1.1); /* Slightly zoom in to eliminate borders */
            transition: transform 0.3s ease;
        }

        .profile-link:hover .profile-img {
            transform: scale(1.15);
        }
        @media (max-width: 768px) {
            .header-container, .navbar-container {
                padding: 0 1rem;
            }
            
            .logo h1 {
                font-size: 1.5rem;
            }
            
            .login-btn a {
                padding: 6px 15px;
                font-size: 0.9rem;
            }
            
            .circular-image {
                width: 40px;
                height: 40px;
            }
            
            .footer-container {
                text-align: center;
            }
            
            .logo-circle {
                margin: 0 auto 1.5rem;
            }
        }

    </style>
</head>
<body>
    {{-- Header --}}
    <header>
        <div class="header-container">
            <div class="logo d-flex align-items-center">
                <a href="/" class="nav-link d-flex align-items-center p-0">
                    <img src="/images/logo2.png" class="img-fluid" alt="Adopta Un Prieten Logo">
                    <h1>AdoptaUnPrieten</h1>
                </a>
            </div>
            <div class="d-flex align-items-center">
                <div class="login-btn">
                    @if (Auth::check())
                    <a href="/logout" class="btn btn-outline-light">Deconectare</a>
                    @else
                    <a href="/register" class="btn btn-outline-light me-2">Înregistrare</a>
                    <a href="/login" class="btn btn-light">Autentificare</a>
                    @endif
                </div>
                @if (Auth::check())
                <div class="profile-container" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Bună, {{ Auth::user()->fname }}">
                    <a class="profile-link" href="/profile">
                        <div class="profile-image-wrapper">
                            <img src="{{ asset('uploads/'.Auth::user()->image) }}" 
                                alt="Profile Image" 
                                class="profile-img">
                        </div>
                    </a>
                </div>
                @endif
            </div>
        </div>
    </header>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="navbar-container container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="/">Acasă</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Căutare
                        </a>
                        <ul class="dropdown-menu p-3 shadow" style="min-width: 280px; border: none;">
                            <li>
                                <form method="GET" action="{{ route('filter-pets') }}">
                                    <div class="mb-3">
                                        <label for="animalType" class="form-label small text-muted mb-2">Selectează tipul de animal</label>
                                        <select class="form-select form-select-sm" id="animalType" name="animal_type" style="border-radius: 20px; border-color: #ddd; padding: 8px 15px;">
                                            <option value="" selected disabled>-- Alege --</option>
                                            <option value="Cățel" class="py-2">🐶 Cățel</option>
                                            <option value="Pisică" class="py-2">🐱 Pisică</option>
                                            <option value="Pasăre" class="py-2">🦜 Pasăre</option>
                                            <option value="Pește" class="py-2">🐠 Pește</option>
                                            <option value="Iepure" class="py-2">🐇 Iepure</option>
                                            <option value="Altul" class="py-2">🐾 Altul</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2" style="background: linear-gradient(135deg, #FF6B9D, #C71585); border: none; font-weight: 500;">
                                        <i class="fas fa-filter me-2"></i>Filtrează
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/about-us">Despre Noi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/how-it-works">Întrebări</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Content --}}
    <main>
        @yield('content')
    </main>

    {{-- New Footer --}}
    <footer>
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-logo">
                    <img src="/images/logo2.png" alt="AdoptaUnPrieten Logo">
                    <h3>AdoptaUnPrieten</h3>
                    <p>Un prieten nu se cumpără, se adoptă!</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="footer-links">
                    <h4>Link-uri rapide</h4>
                    <ul>
                        <li><a href="/"><i class="fas fa-home"></i> Acasă</a></li>
                        <li><a href="/about-us"><i class="fas fa-info-circle"></i> Despre Noi</a></li>
                        <li><a href="/contact"><i class="fas fa-envelope"></i> Contact</a></li>
                        <li><a href="/how-it-works"><i class="fas fa-question-circle"></i> Întrebări</a></li>
                        <li><a href="/conditions"><i class="fas fa-file-alt"></i> Termeni și Servicii</a></li>
                    </ul>
                </div>
                
                <div class="footer-links">
                    <h4>Adopție</h4>
                    <ul>
                        <li><a href="{{ url('filter-pets?type=Cățel') }}"><i class="fas fa-dog"></i> Adopție Căței</a></li>
                        <li><a href="{{ url('filter-pets?type=Pisică') }}"><i class="fas fa-cat"></i> Adopție Pisici</a></li>
                        <li><a href="{{ url('filter-pets?type=Pasăre') }}"><i class="fas fa-dove"></i> Adopție Păsări</a></li>
                        <li><a href="{{ url('filter-pets?type=Iepure') }}"><i class="fas fa-paw"></i> Adopție Iepuri</a></li>
                        <li><a href="{{ url('filter-pets?type=Pește,Altul') }}"><i class="fas fa-fish"></i> Alte Animale</a></li>
                    </ul>
                </div>
                
                <div class="footer-links">
                    <h4>Contact</h4>
                    <ul>
                        <li><a href="mailto:contact@adoptaunprieten.ro"><i class="fas fa-envelope"></i> contact@adoptaunprieten.ro</a></li>
                        <li><a href="tel:+40712345678"><i class="fas fa-phone"></i> +40 712 345 678</a></li>
                        <li><a href="#"><i class="fas fa-map-marker-alt"></i> București, România</a></li>
                    </ul>
                    <!-- @if (!Auth::check())
                    <a href="./register" class="btn btn-light mt-3" style="border-radius: 30px; padding: 0.5rem 1.5rem; font-weight: 600; color: #C71585;">
                        <i class="fas fa-user-plus me-2"></i> Înregistrează-te
                    </a>
                    @endif -->
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="footer-container">
                <p>Copyright &copy; 2025 AdoptaUnPrieten. Toate drepturile rezervate.</p>
            </div>
        </div>
    </footer>

        

    {{-- JavaScript --}}
    @yield('js')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize tooltips
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
            
            // Add active class to current page link
            const currentPage = location.pathname.split('/').pop() || 'index';
            document.querySelectorAll('.nav-link').forEach(link => {
                if(link.getAttribute('href').includes(currentPage)) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
            
            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if(target) {
                        target.scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>