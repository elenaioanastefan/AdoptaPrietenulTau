@extends('layouts.master')
@section('title','Ce trebuie să știi')

@section('head')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <style>
        :root {
            --primary-pink: #FF6B9D;
            --secondary-pink: #FFB6C1;
            --dark-pink: #C71585;
            --light-pink: #FFF0F5;
            --lighter-pink: #FFF9FB;
        }
        
        .guide-container {
            background-color: var(--light-pink);
            padding: 4rem 0;
            min-height: 100vh;
        }
        
        .guide-content {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 15px 30px rgba(199, 21, 133, 0.1);
            max-width: 800px;
            margin: 0 auto;
        }
        
        .guide-title {
            color: var(--dark-pink);
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
            position: relative;
            padding-bottom: 1rem;
        }
        
        .guide-title::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-pink), var(--secondary-pink));
        }
        
        .guide-subtitle {
            color: var(--dark-pink);
            font-size: 1.8rem;
            font-weight: 600;
            margin: 2rem 0 1.5rem;
            position: relative;
            padding-left: 1.5rem;
        }
        
        .guide-subtitle::before {
            content: "";
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 8px;
            height: 30px;
            background: var(--primary-pink);
            border-radius: 4px;
        }
        
        .guide-text {
            color: #555;
            line-height: 1.8;
            margin-bottom: 1.5rem;
            text-align: justify;
            font-size: 1.1rem;
        }
        
        .guide-list {
            list-style-type: none;
            padding-left: 0;
            margin-bottom: 2rem;
        }
        
        .guide-list li {
            padding: 0.8rem 0;
            padding-left: 2rem;
            position: relative;
            color: #555;
            font-size: 1.1rem;
            line-height: 1.6;
        }
        
        .guide-list li::before {
            content: "";
            position: absolute;
            left: 0;
            top: 1.2rem;
            width: 12px;
            height: 12px;
            background-color: var(--primary-pink);
            border-radius: 50%;
            transform: translateY(-50%);
        }
        
        .highlight-box {
            background-color: var(--lighter-pink);
            border-left: 4px solid var(--primary-pink);
            padding: 1.5rem;
            border-radius: 8px;
            margin: 2rem 0;
        }
        
        @media (max-width: 768px) {
            .guide-content {
                padding: 2rem;
            }
            
            .guide-title {
                font-size: 2rem;
            }
            
            .guide-subtitle {
                font-size: 1.5rem;
            }
        }
    </style>
@endsection

@section('content')
<div class="guide-container">
    <div class="container">
        <div class="guide-content">
            <h1 class="guide-title">Ce trebuie să știi înainte de a adopta</h1>
            
            <p class="guide-text">Adoptarea unui animal de companie este o responsabilitate mare și o decizie importantă. Fie că este vorba de un câine, pisică, iepure sau alt tip de animal, este esențial să fii bine informat înainte de a face pasul. Acest ghid te va ajuta să înțelegi ce trebuie să iei în considerare pentru a asigura o tranziție lină și o relație armonioasă cu noul tău prieten.</p>
            
            <div class="highlight-box">
                <p class="guide-text">Adopția unui animal este o angajare pe termen lung, dar cu o pregătire adecvată, poți construi o relație plină de satisfacții și dragoste reciprocă.</p>
            </div>
            
            <h2 class="guide-subtitle">Beneficiile adoptării unui animal</h2>
            <ul class="guide-list">
                <li>Adoptarea unui animal poate aduce multă bucurie și companie în viața ta.</li>
                <li>Animalele de companie pot fi o sursă excelentă de suport emoțional și pot contribui la bunăstarea mentală.</li>
                <li>Animalele adoptate pot fi deja dresate și pregătite pentru a se adapta într-un nou cămin.</li>
            </ul>

            <h2 class="guide-subtitle">Provocările adoptării unui animal</h2>
            <ul class="guide-list">
                <li>Este posibil să fie nevoie de timp pentru a învăța obiceiurile și nevoile specifice ale animalului.</li>
                <li>Unele animale pot avea probleme de comportament care necesită atenție și dresaj suplimentar.</li>
                <li>Costurile de întreținere și îngrijire pot fi semnificative, în funcție de tipul și nevoile animalului.</li>
            </ul>

            <h2 class="guide-subtitle">Recomandări pentru adoptare</h2>
            <p class="guide-text">Înainte de a adopta un animal, este important să faci o cercetare amănunțită. Vizitează centrele de adopție sau adăposturile pentru a cunoaște animalele disponibile. Întreabă despre istoricul lor, comportamentul și nevoile specifice.</p>
            
            <p class="guide-text">Asigură-te că ai timpul, resursele și angajamentul necesar pentru a îngriji animalul pe termen lung. Fă-ți un plan pentru integrarea lui în viața ta și oferă-i un mediu stabil și iubitor.</p>

            <h2 class="guide-subtitle">La sosirea acasă</h2>
            <ul class="guide-list">
                <li>Introduceți animalul în noul său cămin treptat, oferindu-i timp să se adapteze.</li>
                <li>Monitorizează interacțiunile cu altele animale de companie și cu membrii familiei pentru a evita conflictele.</li>
                <li>Stabilește reguli clare și rutine pentru a ajuta animalul să se simtă în siguranță și confortabil.</li>
                <li>Nu tolera comportamentele agresive; colaborează cu un specialist în comportamentul animalelor dacă este necesar.</li>
            </ul>
            
            <div class="text-center mt-5">
                <a href="{{ route('filter-pets') }}" class="btn btn-primary" style="background-color: var(--primary-pink); border-color: var(--primary-pink); padding: 0.8rem 2rem; font-size: 1.1rem;">
                    <i class="fas fa-paw me-2"></i> Vezi animale disponibile
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
@endsection