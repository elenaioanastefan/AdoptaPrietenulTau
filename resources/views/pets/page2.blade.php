@extends('layouts.master')
@section('title','Să adopt sau nu?')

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
        
        .adoption-container {
            background-color: var(--light-pink);
            padding: 4rem 0;
            min-height: 100vh;
        }
        
        .adoption-content {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 15px 30px rgba(199, 21, 133, 0.1);
            max-width: 800px;
            margin: 0 auto;
        }
        
        .adoption-title {
            color: var(--dark-pink);
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
            position: relative;
            padding-bottom: 1rem;
        }
        
        .adoption-title::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-pink), var(--secondary-pink));
        }
        
        .adoption-subtitle {
            color: var(--dark-pink);
            font-size: 1.8rem;
            font-weight: 600;
            margin: 2rem 0 1.5rem;
            position: relative;
            padding-left: 1.5rem;
        }
        
        .adoption-subtitle::before {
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
        
        .adoption-text {
            color: #555;
            line-height: 1.8;
            margin-bottom: 1.5rem;
            text-align: justify;
            font-size: 1.1rem;
        }
        
        .adoption-list {
            list-style-type: none;
            padding-left: 0;
            margin-bottom: 2rem;
        }
        
        .adoption-list li {
            padding: 0.8rem 0;
            padding-left: 2rem;
            position: relative;
            color: #555;
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 0.5rem;
        }
        
        .adoption-list li::before {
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
        
        .feature-icon {
            color: var(--primary-pink);
            font-size: 1.5rem;
            margin-right: 1rem;
        }
        
        .pros-cons-container {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            margin: 2rem 0;
        }
        
        .pros-box, .cons-box {
            flex: 1;
            min-width: 300px;
            padding: 1.5rem;
            border-radius: 15px;
        }
        
        .pros-box {
            background-color: rgba(255, 182, 193, 0.2);
            border: 2px solid var(--secondary-pink);
        }
        
        .cons-box {
            background-color: rgba(255, 107, 157, 0.1);
            border: 2px solid var(--primary-pink);
        }
        
        .pros-title, .cons-title {
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }
        
        .pros-title {
            color: var(--dark-pink);
        }
        
        .cons-title {
            color: #555;
        }
        
        @media (max-width: 768px) {
            .adoption-content {
                padding: 2rem;
            }
            
            .adoption-title {
                font-size: 2rem;
            }
            
            .adoption-subtitle {
                font-size: 1.5rem;
            }
            
            .pros-box, .cons-box {
                min-width: 100%;
            }
        }
    </style>
@endsection

@section('content')
<div class="adoption-container">
    <div class="container">
        <div class="adoption-content">
            <h1 class="adoption-title">Să adopți sau să cumperi? Alegerea care schimbă vieți</h1>
            
            <p class="adoption-text">Când vine vorba de a aduce un nou prieten în viața ta, ai două opțiuni: adopția sau cumpărarea. Deși ambele opțiuni au avantajele lor, adopția oferă beneficii semnificative care nu doar că îmbunătățesc viața animalului tău, dar și contribuie la binele întregii comunități.</p>
            
            <div class="highlight-box">
                <p class="adoption-text">Alegând să adopți, nu doar că salvezi o viață, dar faci și o declarație puternică despre compasiune și responsabilitate.</p>
            </div>
            
            <div class="pros-cons-container">
                <div class="pros-box">
                    <h3 class="pros-title"><i class="fas fa-heart feature-icon"></i> De ce să adopți</h3>
                    <ul class="adoption-list">
                        <li><strong>O a doua șansă:</strong> Oferi unui animal abandonat șansa la o viață fericită</li>
                        <li><strong>Costuri accesibile:</strong> Animalele adoptate sunt de obicei sterilizate, vaccinate și microcipate</li>
                        <li><strong>Companioni pregătiți:</strong> Multe sunt deja dresate și socializate</li>
                        <li><strong>Impact pozitiv:</strong> Reduci suprapopularea adăposturilor</li>
                    </ul>
                </div>
                
                <div class="cons-box">
                    <h3 class="cons-title"><i class="fas fa-exclamation-triangle feature-icon"></i> Riscurile cumpărării</h3>
                    <ul class="adoption-list">
                        <li><strong>Practici nesănătoase:</strong> Mulți crescători prioritizează profitul față de bunăstare</li>
                        <li><strong>Costuri ridicate:</strong> Prețul de achiziție poate fi foarte mare</li>
                        <li><strong>Probleme genetice:</strong> Riscul de boli ereditare este mai mare</li>
                        <li><strong>Împovărare:</strong> Contribui la problema suprapopulării</li>
                    </ul>
                </div>
            </div>

            <h2 class="adoption-subtitle">Cum să faci o alegere înțeleaptă</h2>
            <p class="adoption-text">Dacă decizi să adopți, este important să faci o cercetare amănunțită. Vizitează adăposturile locale, vorbește cu personalul pentru a înțelege istoricul și nevoile animalului și asigură-te că ești pregătit să oferi un cămin iubitor.</p>
            
            <p class="adoption-text">În plus, pregătește-ți casa pentru sosirea animalului și stabilește reguli și rutine care să ajute animalul să se adapteze. Oferă-i timpul și atenția necesară pentru a se adapta și fii pregătit să investești în îngrijirea sa pe termen lung.</p>

            <div class="text-center mt-5">
                <a href="{{ route('filter-pets') }}" class="btn btn-primary" style="background-color: var(--primary-pink); border-color: var(--primary-pink); padding: 0.8rem 2rem; font-size: 1.1rem;">
                    <i class="fas fa-paw me-2"></i> Descoperă animale disponibile
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
@endsection