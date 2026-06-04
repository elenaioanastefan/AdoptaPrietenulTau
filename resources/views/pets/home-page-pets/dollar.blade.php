@extends('layouts.master')
@section('title','Miți')

@section('head')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    :root {
        --primary-pink: #FF6B9D;
        --secondary-pink: #FFB6C1;
        --dark-pink: #C71585;
        --light-pink: #FFF0F5;
        --lighter-pink: #FFF9FB;
    }
    
    .pet-profile-container {
        background-color: var(--light-pink);
        padding: 4rem 0;
        min-height: 100vh;
    }
    
    .pet-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 30px rgba(199, 21, 133, 0.1);
        overflow: hidden;
        max-width: 800px;
        margin: 0 auto;
        border: none;
        position: relative;
    }
    
    .pet-image-container {
        position: relative;
        height: 400px;
        overflow: hidden;
    }
    
    .pet-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
    }
    
    .pet-header-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
        padding: 2rem 2rem 1rem;
        color: white;
    }
    
    .pet-name {
        color: white;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
    }
    
    .pet-meta {
        display: flex;
        gap: 1.5rem;
        align-items: center;
        margin-bottom: 1rem;
    }
    
    .pet-type {
        background-color: var(--primary-pink);
        color: white;
        padding: 0.3rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
    }
    
    .pet-status {
        background-color: white;
        color: var(--dark-pink);
        padding: 0.3rem 1rem;
        border-radius: 20px;
        font-weight: 600;
    }
    
    .pet-details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        padding: 2rem;
        background-color: var(--lighter-pink);
        border-bottom: 1px solid var(--secondary-pink);
    }
    
    .detail-card {
        background: white;
        padding: 1rem;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 3px 10px rgba(199, 21, 133, 0.05);
    }
    
    .detail-label {
        font-size: 0.9rem;
        color: var(--dark-pink);
        margin-bottom: 0.3rem;
    }
    
    .detail-value {
        font-weight: 600;
        font-size: 1.1rem;
        color: #333;
    }
    
    .pet-description {
        padding: 2rem;
        color: #555;
        line-height: 1.8;
    }
    
    .pet-description p {
        margin-bottom: 1.5rem;
    }
    
    .back-button {
        display: inline-block;
        margin-top: 1rem;
        color: var(--dark-pink);
        font-weight: 600;
        text-decoration: none;
    }
    
    @media (max-width: 768px) {
        .pet-header-overlay {
            padding: 1.5rem;
        }
        
        .pet-name {
            font-size: 2rem;
        }
        
        .pet-meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
        
        .pet-details-grid {
            grid-template-columns: 1fr;
            padding: 1.5rem;
        }
    }
</style>
@endsection

@section('content')
<div class="pet-profile-container">
    <div class="container">
        <div class="pet-card">
            <div class="pet-image-container">
                <img src="../images/miti.jpg" alt="Miți" class="pet-image">
                <div class="pet-header-overlay">
                    <h1 class="pet-name">Miți</h1>
                    <div class="pet-meta">
                        <span class="pet-type">Hamster</span>
                        <span class="pet-status"><i class="fas fa-heart me-1"></i> Adoptat</span>
                    </div>
                </div>
            </div>
            
            <div class="pet-details-grid">
                <div class="detail-card">
                    <div class="detail-label">Vârstă</div>
                    <div class="detail-value">Tânăr</div>
                </div>
                <div class="detail-card">
                    <div class="detail-label">Gen</div>
                    <div class="detail-value">Femelă</div>
                </div>
                <div class="detail-card">
                    <div class="detail-label">Mărime</div>
                    <div class="detail-value">Mic</div>
                </div>
                <div class="detail-card">
                    <div class="detail-label">Oraș</div>
                    <div class="detail-value">Slatina</div>
                </div>
            </div>
            
            <div class="pet-description">
                <p>Miți este o femelă hamster adorabilă care și-a găsit recent o nouă familie. Înainte de a ajunge în căminul ei actual, Miți a trăit alături de o familie iubitoare care a fost nevoită să o dea spre adopție din cauza alergiilor severe ale copiilor.</p>
                
                <p>Miți a fost un membru vesel și jucăuș al familiei, aducând multă bucurie și zâmbete în viața lor. Din păcate, alergiile copiilor au făcut imposibilă continuarea coabitării, așa că familia a decis să-i găsească o nouă casă unde să fie iubită și îngrijită.</p>
                
                <p>Acum, Miți trăiește fericită alături de noua ei familie, care îi oferă căldura și atenția de care are nevoie. Cu o personalitate plină de energie și curiozitate, Miți continuă să aducă bucurie în viețile celor din jurul ei. Este un hamster jucăuș și plin de viață, care se adaptează cu ușurință la noul său cămin și se bucură de fiecare zi alături de noii ei stăpâni.</p>
                
                <a href="/" class="back-button">
                    <i class="fas fa-arrow-left me-2"></i> Înapoi la pagina principală
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
@endsection