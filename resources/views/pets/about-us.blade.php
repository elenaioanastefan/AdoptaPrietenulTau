@extends('layouts.master')
@section('title','Despre Noi')

@section('head')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <style>
        :root {
            --primary-pink: #FF6B9D;
            --secondary-pink: #FFB6C1;
            --dark-pink: #C71585;
            --light-pink: #FFF0F5;
        }
        
        .about-us-hero {
            background: linear-gradient(135deg, var(--light-pink), white);
            padding: 5rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .about-us-hero::before {
            content: "";
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background-color: var(--secondary-pink);
            border-radius: 50%;
            opacity: 0.2;
        }
        
        .about-us-hero::after {
            content: "";
            position: absolute;
            bottom: -100px;
            left: -100px;
            width: 300px;
            height: 300px;
            background-color: var(--primary-pink);
            border-radius: 50%;
            opacity: 0.1;
        }
        
        .about-us-img {
            position: relative;
            z-index: 2;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(199, 21, 133, 0.2);
            transition: transform 0.5s ease;
            border: 5px solid white;
            width: 80%; /* Added to control container size */
            max-width: 400px; /* Added to limit maximum size */
            margin: 0 auto; /* Center the image container */
        }
        
        .about-us-img:hover {
            transform: translateY(-10px);
        }
        
        .about-us-img img {
            width: 100%; /* Changed to 100% to fill its container */
            height: auto; /* Changed to auto to maintain aspect ratio */
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .about-us-img:hover img {
            transform: scale(1.05);
        }
        
        .about-content h1 {
            font-size: 3rem;
            font-weight: 700;
            color: var(--dark-pink);
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
        }
        
        .about-content h1::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-pink), var(--secondary-pink));
        }
        
        .about-content p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
            margin-bottom: 2rem;
        }
        
        .features-title {
            font-size: 1.5rem;
            color: var(--dark-pink);
            margin-bottom: 2rem;
            font-weight: 600;
        }
        
        .about-sub h6 {
            font-size: 1.1rem;
            margin-bottom: 1.2rem;
            color: #444;
            display: flex;
            align-items: center;
        }
        
        .about-sub .fa-check {
            color: var(--primary-pink);
            background-color: var(--light-pink);
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }
        
        @media (max-width: 768px) {
            .about-content h1 {
                font-size: 2.2rem;
                margin-top: 2rem;
            }
            
            .about-us-img {
                max-width: 300px; /* Smaller max-width for mobile */
            }
        }
    </style>
@endsection

@section('content')
<section class="about-us-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="about-us-img">
                    <img src="images/featured_2.jpg" alt="Despre noi - Adopta Un Prieten">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-content">
                    <h1>Despre Noi</h1>
                    <p>Acest site este creat pentru a ajuta persoanele din România să adopte sau să ofere spre adopție diverse animale. Este foarte important ca persoana care adoptă să își asume responsabilitatea de a avea grijă de animăluț. De asemenea, este important ca cei care pun spre adopție să ofere cât mai multe detalii despre animal.</p>
                    
                    <h5 class="features-title">Cum poți să utilizezi Adopta Un Prieten:</h5>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="about-sub">
                                <h6><i class="fa fa-check"></i><span>Pune un animal spre adopție</span></h6>
                                <h6><i class="fa fa-check"></i><span>Contactează ultimul proprietar</span></h6>
                                <h6><i class="fa fa-check"></i><span>Vezi multe anunțuri</span></h6>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="about-sub">
                                <h6><i class="fa fa-check"></i><span>Adoptă un animal</span></h6>
                                <h6><i class="fa fa-check"></i><span>Cunoaște animalul înainte</span></h6>
                                <h6><i class="fa fa-check"></i><span>Promovează cazuri dificile</span></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('js')
@endsection