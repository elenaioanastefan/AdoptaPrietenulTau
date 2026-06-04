@extends('layouts.master')
@section('title','Termeni și Servicii')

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
    
    .terms-container {
        background-color: var(--light-pink);
        padding: 4rem 0;
        min-height: 100vh;
    }
    
    .terms-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(199, 21, 133, 0.1);
        padding: 3rem;
        max-width: 900px;
        margin: 0 auto;
        border: none;
    }
    
    .terms-header {
        text-align: center;
        margin-bottom: 3rem;
        position: relative;
        padding-bottom: 1.5rem;
    }
    
    .terms-header h1 {
        color: var(--dark-pink);
        font-weight: 700;
        margin-bottom: 1rem;
    }
    
    .terms-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 25%;
        right: 25%;
        height: 3px;
        background: linear-gradient(to right, var(--primary-pink), var(--dark-pink));
    }
    
    .terms-content {
        color: #555;
        line-height: 1.8;
    }
    
    .terms-content h4 {
        color: var(--dark-pink);
        margin-top: 2rem;
        margin-bottom: 1rem;
        font-weight: 600;
    }
    
    .terms-content p {
        margin-bottom: 1.5rem;
    }
    
    .update-date {
        color: var(--primary-pink);
        font-weight: 500;
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .disclaimer {
        background-color: var(--lighter-pink);
        padding: 1.5rem;
        border-radius: 10px;
        margin-top: 3rem;
        border-left: 4px solid var(--primary-pink);
    }
    
    .back-button {
        display: inline-flex;
        align-items: center;
        margin-top: 3rem;
        color: white;
        background-color: var(--primary-pink);
        padding: 0.7rem 1.5rem;
        border-radius: 30px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .back-button:hover {
        background-color: var(--dark-pink);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(199, 21, 133, 0.3);
    }
    
    .back-button i {
        margin-right: 8px;
    }
    
    @media (max-width: 768px) {
        .terms-card {
            padding: 2rem;
        }
        
        .terms-header h1 {
            font-size: 1.8rem;
        }
    }
</style>
@endsection

@section('content')
<div class="terms-container">
    <div class="container">
        <div class="terms-card">
            <div class="terms-header">
                <h1>Termeni și Servicii</h1>
                <p class="update-date">Actualizat la 1 Iunie 2025</p>
            </div>
            
            <div class="terms-content">
                <h4>1. Utilizarea site-ului</h4>
                <p>Acest site este destinat în primul rând scopurilor educaționale și de informare. Toate informațiile prezentate sunt fictive și au rolul de a demonstra funcționalitățile unui site web dedicat adopției de animale.</p>
                
                <h4>2. Conținutul site-ului</h4>
                <p>Toate imaginile și descrierile animalelor prezentate pe acest site sunt fictive. Animalele prezentate nu există în realitate, iar procesul de adopție prezentat este simulat.</p>
                
                <h4>3. Confidențialitatea datelor</h4>
                <p>Site-ul nu colectează date personale cu adevărat. Orice informație introdusă în formularul de contact sau alte secțiuni interactive este folosită doar pentru demonstrație și nu este stocată sau procesată.</p>
                
                <h4>4. Drepturi de autor</h4>
                <p>Toate elementele grafice și conținutul textual de pe acest site sunt proprietatea creatorului site-ului sau sunt utilizate sub licențe care permit utilizarea lor în scop educațional.</p>
                
                <div class="disclaimer">
                    <h4>Disclaimer</h4>
                    <p>Acest site a fost creat exclusiv pentru scopuri educaționale. Animalele prezentate nu există în realitate, iar procesul de adopție este simulat. Site-ul nu are legătură cu nicio organizație reală de adopție a animalelor.</p>
                </div>
                
                <div class="text-center">
                    <a href="/" class="back-button">
                        <i class="fas fa-arrow-left"></i> Înapoi la pagina principală
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
@endsection