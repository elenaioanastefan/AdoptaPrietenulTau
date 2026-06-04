<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="./images/logo2.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <title>@yield('title')</title>
    <style>
        :root {
            --primary-pink: #FF6B9D;
            --secondary-pink: #FFB6C1;
            --dark-pink: #C71585;
            --light-pink: #FFF0F5;
            --sidebar-width: 280px;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        /* Header */
        header {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .logo img {
            height: 40px;
            margin-right: 10px;
        }
        
        .logo h1 {
            color: var(--dark-pink);
            font-weight: 700;
            margin: 0;
        }
        
        .login-btn a {
            color: var(--dark-pink);
            text-decoration: none;
            margin: 0 10px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .login-btn a:hover {
            color: var(--primary-pink);
        }
        
        .circular-image img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--light-pink);
        }
        
        /* Sidebar */
        #wrapper {
            min-height: calc(100vh - 72px);
        }
        
        #sidebar {
            background: linear-gradient(180deg, var(--primary-pink), var(--dark-pink));
            width: var(--sidebar-width);
            min-height: 100%;
            position: relative;
            transition: all 0.3s;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        #sidebar.active {
            margin-left: -280px;
        }
        
        #sidebar .navbar-nav {
            padding-top: 20px;
        }
        
        #sidebar .nav-item {
            margin-bottom: 5px;
            transition: all 0.3s;
        }
        
        #sidebar .nav-link {
            color: white;
            padding: 12px 15px;
            border-radius: 0 30px 30px 0;
            display: flex;
            align-items: center;
            transition: all 0.3s;
        }
        
        #sidebar .nav-link:hover,
        #sidebar .nav-link.active {
            background-color: white;
            color: var(--dark-pink);
        }
        
        #sidebar .nav-link i {
            width: 25px;
            text-align: center;
            font-size: 1.1rem;
        }
        
        #sidebar .sidebar-item {
            font-weight: 500;
        }
        
        /* Content */
        #content {
            width: calc(100% - var(--sidebar-width));
            padding: 20px;
            transition: all 0.3s;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -280px;
                position: fixed;
                z-index: 999;
                height: 100%;
            }
            
            #sidebar.active {
                margin-left: 0;
            }
            
            #content {
                width: 100%;
            }
            
            .logo h1 {
                font-size: 1.5rem;
            }
        }
        footer {
            background: linear-gradient(135deg, var(--primary-pink), var(--dark-pink));
            color: white;
            padding-top: 3rem;
            margin-top: 2rem;
            position: relative;
        }

        .footer-container {
            padding: 0 2rem;
        }

        .footer-list a {
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .footer-list a:hover {
            color: var(--light-pink);
            transform: translateX(5px);
        }

        .footer-list i {
            width: 25px;
            text-align: center;
        }

        h5 {
            font-weight: 600;
            position: relative;
            padding-bottom: 10px;
            margin-bottom: 1.5rem;
        }

        h5::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: white;
        }

        .social-icons {
            display: flex;
            gap: 15px;
        }

        .social-icons a {
            color: white;
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            color: var(--light-pink);
            transform: translateY(-3px);
        }

        .footer-btn {
            background-color: white;
            color: var(--dark-pink);
            border: none;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-bottom: 1rem;
        }

        .footer-btn:hover {
            background-color: var(--light-pink);
            transform: translateY(-3px);
        }

        .footer-btn a {
            color: var(--dark-pink);
            text-decoration: none;
        }

        .copyright {
            background-color: rgba(0, 0, 0, 0.2);
            padding: 1rem;
            margin-top: 2rem;
        }

        /* Ajustări pentru conținut */
        #wrapper {
            min-height: calc(100vh - 72px - 100px); /* Scădem înălțimea footerului */
        }

        @media (max-width: 768px) {
            .footer-container {
                text-align: center;
            }
            
            h5::after {
                left: 50%;
                transform: translateX(-50%);
            }
            
            .social-icons {
                justify-content: center;
            }
            
            .footer-list {
                padding-left: 0;
            }
        }
    </style>
    @yield('head')
</head>
<body>
    {{-- Header --}}
    <header class="bg-white">
        <div class="container-fluid d-flex align-items-center justify-content-between py-2">
            <div class="logo d-flex align-items-center">
                <a href="/" class="nav-link d-flex align-items-center text-decoration-none">
                    <img src="./images/logo2.png" class="img-fluid" alt="Logo" height="40">
                    <h1 class="fs-3 mb-0 ms-2">AdoptaUnPrieten</h1>
                </a>
            </div>
            <div class="d-flex align-items-center">
                <div class="login-btn me-3">
                    @if (Auth::check()) 
                        <a href="./logout" class="text-decoration-none">Deconectare</a>
                    @else
                        <a href="./register" class="text-decoration-none me-2">Înregistrare</a>
                        <a href="./login" class="text-decoration-none">Autentificare</a>
                    @endif
                </div>
                @if (Auth::check())
                    <div class="profile circular-image" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Bună, {{$user->fname}}">
                        <a class="navbar-brand" href="./profile">
                            <img src="{{asset('uploads/'.$user->image)}}" alt="Profile" class="img-fluid">
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </header>

    <div id="wrapper" class="d-flex">
        <!-- SideBar -->
        <nav id="sidebar" class="bg-primary">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="./profile" class="nav-link text-white" aria-current="page">
                        <i class="fa-solid fa-user pe-2"></i>
                        <span class="sidebar-item">Profil</span>
                    </a>
                </li>
                @if($user->is_admin)
                    <li class="nav-item">
                        <a href="./users" class="nav-link text-white" aria-current="page">
                            <i class="fa-solid fa-users pe-2"></i>
                            <span class="sidebar-item">Utilizatori</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="./pets" class="nav-link text-white" aria-current="page">
                            <i class="fa-solid fa-cat pe-2"></i>
                            <span class="sidebar-item">Animăluțe</span>
                        </a>
                    </li>
                @endif
                <li class="nav-item">
                    <a href="./add-pet" class="nav-link text-white" aria-current="page">
                        <i class="fa-solid fa-paw pe-2"></i>
                        <span class="sidebar-item">Adaugă Animal</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="./settings" class="nav-link text-white" aria-current="page">
                        <i class="fa-solid fa-gear pe-2"></i>
                        <span class="sidebar-item">Setări</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="./logout" class="nav-link text-white" aria-current="page">
                        <i class="fa-solid fa-right-from-bracket pe-2"></i>
                        <span class="sidebar-item">Deconectare</span>
                    </a>
                </li>
            </ul>
        </nav>
        
        {{-- Content --}}
        <div id="content">
            @yield('content')
        </div>
    </div>

    {{-- Footer  --}}
    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
                    <div>
                        <img src="/images/logo2.png" height="100" alt="Logo" loading="lazy" class="mb-3" />
                    </div>
                    <h5 class="text-white">AdoptaUnPrieten</h5>
                    <p class="text-center">Un prieten nu se cumpără, se adoptă!</p>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <h5>Suport</h5>
                    <ul class="list-unstyled footer-list">
                        <li class="mb-2">
                            <a href="how-it-works"><i class="fas fa-question-circle pe-2"></i>Întrebări frecvente</a>
                        </li>
                        <li class="mb-2">
                            <a href="about-us"><i class="fas fa-info-circle pe-2"></i>Despre Noi</a>
                        </li>
                        <li class="mb-2">
                            <a href="contact"><i class="fas fa-envelope pe-2"></i>Contact</a>
                        </li>
                        <li class="mb-2">
                            <a href="conditions"><i class="fas fa-file-alt pe-2"></i>Termeni și condiții</a>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5>Adopție</h5>
                    <ul class="list-unstyled footer-list">
                        <li class="mb-2">
                            <a href="{{ url('filter-pets?type=Cățel') }}"><i class="fas fa-dog pe-2"></i>Căței</a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ url('filter-pets?type=Pisică') }}"><i class="fas fa-cat pe-2"></i>Pisici</a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ url('filter-pets?type=Altul,Pește,Pasăre,Iepure') }}"><i class="fas fa-paw pe-2"></i>Alte animale</a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ url('add-pet') }}"><i class="fas fa-plus-circle pe-2"></i>Adaugă animal</a>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5>Social Media</h5>
                    <p>Urmărește-ne pentru noutăți și poze cu animăluțe</p>
                    @if (!Auth::check())
                    <button class="footer-btn"><a href="./register">Înregistrează-te acum</a></button>
                    @endif
                    <div class="social-icons mt-3">
                        <a target="_blank" href="https://www.facebook.com/" title="Facebook">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a target="_blank" href="https://www.instagram.com/" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a target="_blank" href="#" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a target="_blank" href="#" title="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            
        </div>
    </footer>

        <!-- Copyright -->
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2)">
            <p class="m-0">Copyright &copy; AdoptaUnPrieten 2025 | Toate drepturile rezervate</p>
        </div>
    </footer>
    
    {{-- JavaScript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar on mobile
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Toggle sidebar (you'll need to add a toggle button in your header)
            const sidebarCollapse = document.getElementById('sidebarCollapse');
            if(sidebarCollapse) {
                sidebarCollapse.addEventListener('click', function() {
                    document.getElementById('sidebar').classList.toggle('active');
                });
            }
        });
    </script>
    @yield('js')
</body>
</html>