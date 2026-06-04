@extends('layouts.master')
@section('title','Rasa Pură vs. Mixtă')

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
        
        .breed-container {
            background-color: var(--light-pink);
            padding: 4rem 0;
            min-height: 100vh;
        }
        
        .breed-content {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 15px 30px rgba(199, 21, 133, 0.1);
            max-width: 800px;
            margin: 0 auto;
        }
        
        .breed-title {
            color: var(--dark-pink);
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
            position: relative;
            padding-bottom: 1rem;
        }
        
        .breed-title::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-pink), var(--secondary-pink));
        }
        
        .breed-subtitle {
            color: var(--dark-pink);
            font-size: 1.8rem;
            font-weight: 600;
            margin: 2rem 0 1.5rem;
            position: relative;
            padding-left: 1.5rem;
        }
        
        .breed-subtitle::before {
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
        
        .breed-text {
            color: #555;
            line-height: 1.8;
            margin-bottom: 1.5rem;
            text-align: justify;
            font-size: 1.1rem;
        }
        
        .breed-list {
            list-style-type: none;
            padding-left: 0;
            margin-bottom: 2rem;
        }
        
        .breed-list li {
            padding: 0.8rem 0;
            padding-left: 2rem;
            position: relative;
            color: #555;
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 0.5rem;
        }
        
        .breed-list li::before {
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
        
        .comparison-container {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            margin: 2rem 0;
        }
        
        .pure-box, .mixed-box {
            flex: 1;
            min-width: 300px;
            padding: 1.5rem;
            border-radius: 15px;
        }
        
        .pure-box {
            background-color: rgba(255, 182, 193, 0.2);
            border: 2px solid var(--secondary-pink);
        }
        
        .mixed-box {
            background-color: rgba(255, 107, 157, 0.1);
            border: 2px solid var(--primary-pink);
        }
        
        .pure-title, .mixed-title {
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0.5rem;
            border-radius: 8px;
        }
        
        .pure-title {
            background-color: var(--secondary-pink);
            color: white;
        }
        
        .mixed-title {
            background-color: var(--primary-pink);
            color: white;
        }
        
        .feature-icon {
            color: var(--dark-pink);
            font-size: 1.5rem;
            margin-right: 1rem;
        }
        
        .decision-list {
            background-color: var(--lighter-pink);
            padding: 1.5rem;
            border-radius: 15px;
            margin: 2rem 0;
        }
        
        @media (max-width: 768px) {
            .breed-content {
                padding: 2rem;
            }
            
            .breed-title {
                font-size: 2rem;
            }
            
            .breed-subtitle {
                font-size: 1.5rem;
            }
            
            .pure-box, .mixed-box {
                min-width: 100%;
            }
        }
    </style>
@endsection

@section('content')
<div class="breed-container">
    <div class="container">
        <div class="breed-content">
            <h1 class="breed-title">Rasa Pură vs. Mixtă: Alegerea potrivită</h1>
            
            <p class="breed-text">Atunci când decizi să aduci un animal de companie în viața ta, una dintre întrebările esențiale este dacă să alegi o rasă pură sau una mixtă. Ambele opțiuni au avantaje unice, iar alegerea depinde de stilul tău de viață și preferințe.</p>
            
            <div class="highlight-box">
                <p class="breed-text">Indiferent de alegere, cel mai important este să oferi iubire și îngrijire adecvată noului tău prieten.</p>
            </div>
            
            <div class="comparison-container">
                <div class="pure-box">
                    <h3 class="pure-title"><i class="fas fa-award feature-icon"></i> Rase Pure</h3>
                    <ul class="breed-list">
                        <li><strong>Caracteristici predictibile:</strong> Aspect și comportament conform standardelor rasei</li>
                        <li><strong>Certificări:</strong> Documente care atestă pedigree-ul</li>
                        <li><strong>Potrivite pentru expoziții:</strong> Îndeplinesc criteriile de concurs</li>
                        <li><strong>Istoric cunoscut:</strong> Linie genealogică documentată</li>
                    </ul>
                </div>
                
                <div class="mixed-box">
                    <h3 class="mixed-title"><i class="fas fa-heart feature-icon"></i> Rase Mixte</h3>
                    <ul class="breed-list">
                        <li><strong>Unicitate:</strong> Combinație de trăsături din multiple rase</li>
                        <li><strong>Vigoroasă hibridă:</strong> Poate fi mai rezistentă la boli genetice</li>
                        <li><strong>Cost accesibil:</strong> Adesea mai economice decât rasele pure</li>
                        <li><strong>Personalitate distinctă:</strong> Fiecare animal este unic</li>
                    </ul>
                </div>
            </div>

            <h2 class="breed-subtitle">Care este alegerea potrivită pentru tine?</h2>
            
            <div class="decision-list">
                <ul class="breed-list">
                    <li><strong>Pentru predictibilitate:</strong> Alege o rasă pură dacă vrei să știi exact cum va arăta și se va comporta animalul</li>
                    <li><strong>Pentru unicitate:</strong> Rasele mixte oferă surprize plăcute și trăsături individuale</li>
                    <li><strong>Pentru buget limitat:</strong> Animalele mixte sunt adesea mai accesibile financiar</li>
                    <li><strong>Pentru sănătate:</strong> Hibrizii pot beneficia de "vigor hibrid" reducând riscul unor boli</li>
                </ul>
            </div>

            <h2 class="breed-subtitle">Îngrijirea și responsabilitatea</h2>
            <p class="breed-text">Indiferent de alegere, asigură-te că:</p>
            <ul class="breed-list">
                <li>Faci cercetări amănunțite despre nevoile specifice</li>
                <li>Îți cunoști animalul și îi înțelegi comportamentul</li>
                <li>Oferi un mediu sigur și iubitor</li>
                <li>Îți asumi responsabilitatea pe termen lung</li>
            </ul>

            <div class="text-center mt-5">
                <a href="{{ route('filter-pets') }}" class="btn btn-primary" style="background-color: var(--primary-pink); border-color: var(--primary-pink); padding: 0.8rem 2rem; font-size: 1.1rem;">
                    <i class="fas fa-paw me-2"></i> Găsește-ți prietenul perfect
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
@endsection