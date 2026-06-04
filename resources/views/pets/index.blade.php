@extends('layouts.master')
@section('title','Adopta Un Prieten')

@section('head')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
    <link rel="stylesheet" href="{{asset('/css/home.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css" />
    <style>
        :root {
            --primary-pink: #ff85a2;
            --secondary-pink: #ffb6c1;
            --dark-pink: #c71585;
            --light-pink: #fff0f5;
            --white: #ffffff;
            --soft-shadow: 0 4px 15px rgba(255, 131, 172, 0.2);
        }
        
        body {
            background-color: var(--light-pink);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Main Slider Styling */
        .image-slider {
            position: relative;
            margin-bottom: 3rem;
            border-radius: 0 0 20px 20px;
            overflow: hidden;
            box-shadow: var(--soft-shadow);
            padding-bottom: 15px; /* Adăugăm padding pentru linie */
        }

        .image-slider::after {
            content: "";
            display: block;
            height: 10px;
            background: linear-gradient(90deg, var(--primary-pink), var(--secondary-pink));
            width: 100%;
            position: absolute;
            bottom: 4px; /* Linia la 10px de jos (mai sus decât înainte) */
            left: 0;
        }

        .swiper-slide img {
            width: 100%;
            height: 700px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .swiper-slide:hover img {
            transform: scale(1.03);
        }

        .swiper-slide:hover img {
            transform: scale(1.03);
        }
        
        /* Navigation Arrows */
        .swiper-button-next, .swiper-button-prev {
            color: var(--dark-pink);
            background-color: var(--white);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .swiper-button-next:hover, .swiper-button-prev:hover {
            background-color: var(--primary-pink);
            color: white;
        }
        
        .swiper-button-next::after, .swiper-button-prev::after {
            font-size: 20px;
            font-weight: bold;
        }
        
        /* Featured Pets Section */
        .featured-pets-section {
            background-color: var(--white);
            padding: 3rem 0;
            border-radius: 20px;
            margin: 2rem auto;
            box-shadow: var(--soft-shadow);
            position: relative;
        }
        
        .featured-pets-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 10px;
            background: linear-gradient(90deg, var(--primary-pink), var(--secondary-pink));
            border-radius: 20px 20px 0 0;
        }
        
        .featured-pets-swiper {
            padding: 2rem;
        }
        
        .featured-pet-card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(255, 131, 172, 0.1);
            transition: all 0.3s ease;
            margin: 1rem;
            width: 250px;
            border: 2px solid var(--secondary-pink);
        }
        
        .featured-pet-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(255, 131, 172, 0.2);
        }
        
        .featured-pet-image {
            height: 250px;
            overflow: hidden;
        }
        
        .featured-pet-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .featured-pet-card:hover .featured-pet-image img {
            transform: scale(1.1);
        }
        
        .featured-pet-content {
            padding: 1.5rem;
            text-align: center;
            background-color: var(--light-pink);
        }
        
        .featured-pet-content h3 {
            color: var(--dark-pink);
            margin-bottom: 0.5rem;
            font-size: 1.3rem;
        }
        
        .featured-pet-content p {
            color: #666;
            font-size: 0.9rem;
        }
        
        /* Pet Options Section */
        .pet-options {
            padding: 3rem 0;
            background-color: var(--white);
            border-radius: 20px;
            margin: 2rem auto;
            box-shadow: var(--soft-shadow);
        }
        
        .card-container {
            gap: 2rem;
            justify-content: center;
            margin-top: 2rem;
        }
        
        .pet-options .card {
            width: 200px;
            height: 200px;
            border-radius: 15px;
            overflow: hidden;
            border: none;
            box-shadow: 0 5px 15px rgba(255, 131, 172, 0.1);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .pet-options .card:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgb(255, 255, 255);
           
        }
        
        .pet-options .card:hover p {
            color: white;
        }
        
        .pet-options .card img {
            width: 120px;
            height: 120px;
            object-fit: contain;
            transition: transform 0.3s ease;
        }
        
        .pet-options .card:hover img {
            transform: scale(1.1);
        }
        
        .pet-options .card p {
            color: var(--dark-pink);
            font-weight: 600;
            font-size: 1.2rem;
            margin-top: 1rem;
            transition: color 0.3s ease;
        }
        
        /* Adoption Process Section */
        .adoption-process {
            padding: 3rem 0;
            background-color: var(--white);
            border-radius: 20px;
            margin: 2rem auto;
            box-shadow: var(--soft-shadow);
        }
        
        .adopt-pet-card {
            width: 300px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(255, 131, 172, 0.1);
            transition: all 0.3s ease;
            margin: 1rem;
            border: 2px solid var(--secondary-pink);
        }
        
        .adopt-pet-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(255, 131, 172, 0.3);
        }
        
        .adopt-pet-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .adopt-pet-card h3 {
            padding: 1.5rem;
            text-align: center;
            color: var(--dark-pink) !important;
            transition: color 0.3s ease;
        }
        
        .adopt-pet-card:hover h3 {
            color: var(--primary-pink) !important;
        }
        
        /* Section Titles */
        h1.fw-bold {
            position: relative;
            display: inline-block;
            margin-bottom: 2rem;
            font-size: 2.2rem;
        }
        
        h1.fw-bold::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-pink), var(--secondary-pink));
            border-radius: 2px;
        }
        
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .swiper-slide img {
                height: 300px;
            }
            
            .featured-pet-card {
                width: 200px;
            }
            
            .pet-options .card {
                width: 150px;
                height: 150px;
            }
            
            .pet-options .card img {
                width: 80px;
                height: 80px;
            }
            
            .adopt-pet-card {
                width: 250px;
            }
        }
    /* Stiluri specifice pentru imaginile animăluțelor */
    .featured-pet-image {
        height: 250px;
        width: 100%;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #fff0f5; /* Fundal roz deschis */
        border-bottom: 2px solid #ffb6c1; /* Linie roz sub imagine */
    }
    
    .pet-image {
        width: auto;
        height: 100%;
        max-width: 100%;
        object-fit: contain; /* Asigură că întreaga imagine este vizibilă */
        transition: transform 0.5s ease;
    }
    
    .featured-pet-card:hover .pet-image {
        transform: scale(1.05);
    }
    
    /* Ajustări pentru carduri pe ecrane mici */
    @media (max-width: 768px) {
        .featured-pet-image {
            height: 200px;
        }
        
        .featured-pet-card {
            width: 90%;
            max-width: 300px;
        }
    }
    
    </style>
@endsection

@section('content')
    <!-- Main Image Slider -->
    <main class="image-slider">
        <div class="swiper main-swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <img src="./images/slider9.jpg" alt="Slide 1">
                </div>
                <div class="swiper-slide">
                    <img src="./images/slide1.jpg" alt="Slide 2">
                </div>
                <div class="swiper-slide">
                    <img src="./images/slide12.jpg" alt="Slide 3">
                </div>
                <div class="swiper-slide">
                    <img src="./images/slide11.jpg" alt="Slide 4">
                </div>
                <div class="swiper-slide">
                    <img src="./images/slide14.jpg" alt="Slide 5">
                </div>
                <div class="swiper-slide">
                    <img src="./images/slide16.jpg" alt="Slide 6">
                </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </main>

    <!-- Featured Pets Slider -->
    
    <section class="container-fluid featured-pets-section">
        <div class="container d-flex flex-column align-items-center">
            <div>
                <h1 class="fw-bold text-center" style="color: #c71585;">Animăluțe Adoptate</h1>
            </div>
            <div class="swiper featured-pets-swiper">
                <div class="swiper-wrapper">
                    <!-- Slide 1 - Bruno -->
                    <div class="swiper-slide">
                        <div class="d-flex justify-content-center p-0">
                            <div class="featured-pet-card">
                                <a href="{{ route('duke') }}" class="nav-link">
                                    <div class="featured-pet-image">
                                        <img src="./images/bruno.jpg" alt="Bruno" class="pet-image">
                                    </div>
                                    <div class="featured-pet-content">
                                        <h3 class="text-center fw-bold">Bruno</h3>
                                        <p class="text-center m-0">Mascul</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Slide 2 - Nala -->
                    <div class="swiper-slide">
                        <div class="d-flex justify-content-center p-0">
                            <div class="featured-pet-card">
                                <a href="{{ route('milo') }}" class="nav-link">
                                    <div class="featured-pet-image">
                                        <img src="./images/nala.jpg" alt="Nala" class="pet-image">
                                    </div>
                                    <div class="featured-pet-content">
                                        <h3 class="text-center fw-bold">Nala</h3>
                                        <p class="text-center m-0">Femela</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Slide 3 - Coco -->
                    <div class="swiper-slide">
                        <div class="d-flex justify-content-center p-0">
                            <div class="featured-pet-card">
                                <a href="{{ route('rex') }}" class="nav-link">
                                    <div class="featured-pet-image">
                                        <img src="./images/coco.jpg" alt="Coco" class="pet-image">
                                    </div>
                                    <div class="featured-pet-content">
                                        <h3 class="text-center fw-bold">Coco</h3>
                                        <p class="text-center m-0">Mascul</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Slide 4 - Miți -->
                    <div class="swiper-slide">
                        <div class="d-flex justify-content-center p-0">
                            <div class="featured-pet-card">
                                <a href="{{ route('dollar') }}" class="nav-link">
                                    <div class="featured-pet-image">
                                        <img src="./images/miti.jpg" alt="Miți" class="pet-image">
                                    </div>
                                    <div class="featured-pet-content">
                                        <h3 class="text-center fw-bold">Miți</h3>
                                        <p class="text-center m-0">Femela</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Slide 5 - Puffy -->
                    <div class="swiper-slide">
                        <div class="d-flex justify-content-center p-0">
                            <div class="featured-pet-card">
                                <a href="{{ route('leo') }}" class="nav-link">
                                    <div class="featured-pet-image">
                                        <img src="./images/puffy.jpg" alt="Puffy" class="pet-image">
                                    </div>
                                    <div class="featured-pet-content">
                                        <h3 class="text-center fw-bold">Puffy</h3>
                                        <p class="text-center m-0">Mascul</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </section>

    <!-- Pet Options -->
    <section class="container pet-options my-5">
        <div class="text-center mb-4">
            <h1 class="fw-bold display-5" style="color: #c71585;">Găsește noul tău prieten</h1>
        </div>
        
        <div class="d-flex flex-wrap justify-content-center gap-4">
            <!-- Căței Card -->
            <div class="card border-0 shadow-sm" style="width: 200px;">
                <a class="nav-link text-decoration-none" href="filter-pets?type=Cățel">
                    <div class="p-3 d-flex flex-column align-items-center">
                        <img src="./images/doggPink.png" alt="Câini" class="img-fluid" style="height: 120px; object-fit: contain;">
                        <p class="mt-2 mb-0 fw-semibold" style="color: #c71585;">Căței</p>
                    </div>
                </a>
            </div>
            
            <!-- Pisici Card -->
            <div class="card border-0 shadow-sm" style="width: 200px;">
                <a class="nav-link text-decoration-none" href="filter-pets?type=Pisică">
                    <div class="p-3 d-flex flex-column align-items-center">
                        <img src="./images/catPink.png" alt="Pisici" class="img-fluid" style="height: 120px; object-fit: contain;">
                        <p class="mt-2 mb-0 fw-semibold" style="color: #c71585;">Pisici</p>
                    </div>
                </a>
            </div>
            
            <!-- Alte Animale Card -->
            <div class="card border-0 shadow-sm" style="width: 200px;">
                <a class="nav-link text-decoration-none" href="filter-pets?type=Altul,Pește,Pasăre,Iepure">
                    <div class="p-3 d-flex flex-column align-items-center">
                        <img src="./images/mousePink.png" alt="Alte animale" class="img-fluid" style="height: 120px; object-fit: contain;">
                        <p class="mt-2 mb-0 fw-semibold" style="color: #c71585;">Alte Animale</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Adoption Process -->
    <section class="container adoption-process">
        <div class="text-center mb-4">
            <h1 class="fw-bold display-5" style="color: #c71585;">Procesul de Adopție</h1>
        </div>
        <div class="d-flex flex-wrap justify-content-evenly w-100 pb-3">
            <div class="adopt-pet-card">
                <img src="./images/adopt_process_1.jpg" alt="Ce trebuie să știi">
                <a href="page1" class="nav-link">
                    <h3 class="fw-bold">Ce trebuie să știi</h3>
                </a>
            </div>
            <div class="adopt-pet-card">
                <img src="./images/adopt_process_2.jpg" alt="Să adopt sau nu?">
                <a href="page2" class="nav-link">
                    <h3 class="fw-bold">Să adopt sau nu?</h3>
                </a>
            </div>
            <div class="adopt-pet-card">
                <img src="./images/adopt_process_3.jpg" alt="Rasă pură vs Mixtă">
                <a href="page3" class="nav-link">
                    <h3 class="fw-bold">Rasă pură vs Mixtă</h3>
                </a>
            </div>
        </div>
    </section>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
    <script>
        // Initialize the main Swiper
        const mainSwiper = new Swiper('.main-swiper', {
            spaceBetween: 30,
            slidesPerView: 1,
            loop: true,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            }
        });

        // Initialize the featured pets Swiper
        const featuredPetsSwiper = new Swiper('.featured-pets-swiper', {
            spaceBetween: 30,
            slidesPerView: 1,
            loop: true,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                576: {
                    slidesPerView: 2,
                },
                992: {
                    slidesPerView: 3,
                }
            },
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            }
        });
    </script>
@endsection