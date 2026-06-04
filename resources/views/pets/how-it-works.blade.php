@extends('layouts.master')
@section('title','Întrebări')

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
        
        .faq-hero {
            background: linear-gradient(135deg, var(--light-pink), white);
            padding: 5rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .faq-hero::before {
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
        
        .faq-hero::after {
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
        
        .faq-container {
            background-color: white;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(199, 21, 133, 0.1);
            padding: 3rem;
            position: relative;
            z-index: 2;
            max-width: 900px;
            margin: 0 auto;
        }
        
        .faq-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark-pink);
            margin-bottom: 2rem;
            position: relative;
            display: block;
            text-align: center;
        }
        
        .faq-title::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-pink), var(--secondary-pink));
        }
        
        .faq-item {
            margin-bottom: 1.5rem;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(199, 21, 133, 0.1);
            transition: all 0.3s ease;
        }
        
        .faq-item:hover {
            box-shadow: 0 6px 15px rgba(199, 21, 133, 0.2);
        }
        
        .faq-question {
            background-color: white;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .faq-question h3 {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--dark-pink);
            margin: 0;
        }
        
        .faq-question i {
            font-size: 1.5rem;
            color: var(--primary-pink);
            transition: all 0.3s ease;
        }
        
        .faq-answer {
            background-color: var(--light-pink);
            padding: 0 1.5rem;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .faq-answer p {
            color: #555;
            padding: 1rem 0;
            line-height: 1.6;
        }
        
        .faq-item.active .faq-question {
            background-color: var(--light-pink);
        }
        
        .faq-item.active .faq-question i {
            transform: rotate(180deg);
            color: var(--dark-pink);
        }
        
        .faq-item.active .faq-answer {
            max-height: 500px;
            padding: 0 1.5rem;
        }
        
        @media (max-width: 768px) {
            .faq-title {
                font-size: 2rem;
            }
            
            .faq-container {
                padding: 2rem;
            }
            
            .faq-question h3 {
                font-size: 1.1rem;
            }
        }
    </style>
@endsection

@section('content')
<section class="faq-hero">
    <div class="container">
        <div class="faq-container">
            <h1 class="faq-title">Întrebări</h1>
            
            <div class="faq-list">
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>La ce ar trebui să mă aștept când adopt un animal?</h3>
                        <i class="fa fa-angle-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Asigurați-vă întotdeauna că animalul pe care îl adoptați este potrivit pentru dumneavoastră și familia dumneavoastră. 
                        Acest lucru include personalitatea, sănătatea, vârsta și atitudinea lor față de alte animale de companie și copii. 
                        Dacă aveți mai multe animale de companie sau copii mici, trebuie să vă asigurați că animalul pe care îl adoptați poate fi socializat.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Cât costă adopția?</h3>
                        <i class="fa fa-angle-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Nu se percepe o taxă pentru adopție.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Cum pot să cunosc înainte animalul?</h3>
                        <i class="fa fa-angle-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Accesați profilul animalului de companie făcând click pe "Căutare", apoi selectați animalul dorit. 
                        Faceți click pe „Contact” pentru a contacta direct proprietarul și a solicita mai multe informații.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Cum pot să aflu când apar noi animăluțe?</h3>
                        <i class="fa fa-angle-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Urmăriți-ne atât pe Facebook, cât si pe Instagram pentru a afla mai multe detalii.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('js')
    <script>
        // FAQ functionality
        document.querySelectorAll('.faq-item').forEach(item => {
            const question = item.querySelector('.faq-question');
            question.addEventListener('click', () => {
                item.classList.toggle('active');
                
                // Close other open FAQs
                document.querySelectorAll('.faq-item').forEach(otherItem => {
                    if (otherItem !== item && otherItem.classList.contains('active')) {
                        otherItem.classList.remove('active');
                    }
                });
            });
        });
    </script>
@endsection