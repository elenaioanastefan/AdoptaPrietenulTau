@extends('layouts.master')
@section('title', 'Adoptă Un Prieten')

@section('head')
<link rel="stylesheet" href="{{ asset('/css/pet-profile.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    /* Stiluri generale */
    :root {
        --primary-pink: #FF6B9D;
        --dark-pink: #C71585;
    }
    .pet-card {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: none;
        margin-bottom: 30px;
    }
    
    .pet-image-container {
        height: 350px;
        position: relative;
    }
    
    .pet-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .pet-image:hover {
        transform: scale(1.02);
    }
    
    .pet-name {
        color: #c71585;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .pet-location {
        color: #6c757d;
        font-size: 1.1rem;
    }
    
    .pet-badge {
        background-color: #c71585;
        color: white;
        font-weight: 500;
        padding: 0.5rem 1rem;
        border-radius: 50px;
    }
    
    .divider {
        height: 1px;
        background-color: rgba(199, 21, 133, 0.2);
        margin: 1.5rem 0;
    }
    
    .description-text {
        line-height: 1.7;
        color: #343a40;
    }
    
    /* Secțiune informații generale */
    .general-info-section {
        background-color: #fff;
        border-radius: 10px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .info-item {
        display: flex;
        align-items: center;
        background-color: #f9f9f9;
        border-radius: 8px;
        padding: 12px;
        height: 100%;
        transition: all 0.3s ease;
    }
    
    .info-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(199, 21, 133, 0.1);
    }
    
    .info-icon {
        width: 40px;
        height: 40px;
        background-color: rgba(199, 21, 133, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        color: #c71585;
        font-size: 1.1rem;
    }
    
    .info-label {
        display: block;
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 2px;
    }
    
    .info-value {
        display: block;
        font-weight: 600;
        color: #343a40;
        font-size: 1rem;
    }
    .description-content {
    color: #343a40;
    line-height: 1.7;
    }

    .description-paragraph {
        margin-bottom: 1rem;
        text-align: justify;
    }

    .description-paragraph:last-child {
        margin-bottom: 0;
    }
    /* Secțiune informații medicale */
    .detail-section {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 1.5rem;
    }
    
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1rem;
    }
    
    .medical-badge {
        background-color: rgba(25, 135, 84, 0.1);
        color: #198754;
        border-left: 3px solid #198754;
        padding: 0.5rem 1rem;
        border-radius: 4px;
        margin-bottom: 0.5rem;
        display: inline-flex;
        align-items: center;
    }
    
    .medical-badge i {
        margin-right: 8px;
        font-size: 1.1rem;
    }
    
    .medical-history-section {
        background-color: #fff5f9;
        border-radius: 8px;
        padding: 1.5rem;
        border-left: 4px solid #c71585;
        margin-top: 1.5rem;
    }

    .history-content p {
        margin-bottom: 1rem;
        line-height: 1.6;
        color: #343a40;
    }

    .history-content p:last-child {
        margin-bottom: 0;
    }

    .history-content .text-muted {
        color: #6c757d !important;
    }    

    footer {
        background: linear-gradient(135deg, #C71585, #FF6B9D) !important;
        color: white !important;
    }
    
    
    footer a {
        color: white !important;
    }

    /* Buton adopție */
    .adopt-btn {
        background-color: #c71585;
        border: none;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        color: white;
    }
    
    .adopt-btn:hover {
        background-color: #a0126d;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(199, 21, 133, 0.3);
    }
    
   
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="pet-card">
                <!-- Imagine animal -->
                <div class="pet-image-container">
                    <img src="{{ isset($pet['pet_image']) ? asset('uploads/' . $pet['pet_image']) : asset('images/paw.png') }}"
                         alt="{{ $pet['pet_image'] ?? 'Imagine default' }}"
                         class="pet-image">
                </div>
                
                <!-- Informații principale -->
                <div class="p-4">
                    <!-- Nume și locație -->
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h1 class="pet-name">{{ $pet['pet_name'] ?? 'Unknown' }}</h1>
                            <div class="d-flex align-items-center pet-location">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                <span>{{ $pet->user->city ?? 'Unknown' }}</span>
                            </div>
                        </div>
                        <span class="pet-badge">
                            {{ $pet['is_adopted'] ? 'Adoptat' : 'Disponibil' }}
                        </span>
                    </div>
                    
                    <!-- Informații generale cu pictograme -->
                    <div class="general-info-section mt-4">
                        <h5 class="mb-3" style="color: #c71585;">
                            <i class="fas fa-info-circle me-2"></i>Informații generale
                        </h5>
                        
                        <div class="row g-3">
                            <!-- Vârstă -->
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-birthday-cake"></i>
                                    </div>
                                    <div class="info-content">
                                        <span class="info-label">Vârstă</span>
                                        <span class="info-value">{{ $pet['age'] ?? 'Unknown' }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Gen -->
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-venus-mars"></i>
                                    </div>
                                    <div class="info-content">
                                        <span class="info-label">Gen</span>
                                        <span class="info-value">{{ $pet['gender'] ?? 'Unknown' }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Specie -->
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-paw"></i>
                                    </div>
                                    <div class="info-content">
                                        <span class="info-label">Specie</span>
                                        <span class="info-value">{{ $pet['animal_type'] ?? 'Unknown' }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            
                            <!-- Lungime blăniță -->
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-cut"></i>
                                    </div>
                                    <div class="info-content">
                                        <span class="info-label">Lungime blăniță</span>
                                        <span class="info-value">{{ $pet['coat_length'] ?? 'Unknown' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="divider"></div>
                    
                    <!-- Descriere -->

                    <div class="mb-4">
                        <h5 class="mb-3" style="color: #c71585;">Despre {{ $pet['pet_name'] ?? 'acest animal' }}</h5>
                        <div class="description-content">
                            @php
                                $description = $pet['description'] ?? null;
                                
                                if ($description) {
                                    // Împărțim textul în paragrafe la fiecare două linii noi
                                    $paragraphs = preg_split('/\n\n+/', $description);
                                    
                                    foreach ($paragraphs as $paragraph) {
                                        echo '<p class="description-paragraph">' . nl2br(e(trim($paragraph))) . '</p>';
                                    }
                                } else {
                                    echo '<p class="text-muted">Nu este disponibilă o descriere momentan</p>';
                                }
                            @endphp
                        </div>
                    </div>
                    <!-- Istoric medical -->
                    <div class="medical-history-section mt-4">
                        <h5 class="mb-3" style="color: #c71585;">
                            <i class="fas fa-file-medical me-2"></i>Istoric medical
                        </h5>
                        <div class="history-content">
                            @php
                                // Folosim câmpul 'color' pentru istoric medical
                                $history = $pet['color'] ?? null;
                                
                                if ($history) {
                                    // Împărțim textul în paragrafe la fiecare două linii noi
                                    $paragraphs = preg_split('/\n\n+/', $history);
                                    
                                    foreach ($paragraphs as $paragraph) {
                                        echo '<p class="mb-3">' . nl2br(e(trim($paragraph))) . '</p>';
                                    }
                                } else {
                                    echo '<p class="text-muted">Nu există istoric medical disponibil</p>';
                                }
                            @endphp
                        </div>
                    </div>
                    
                    <!-- Informații medicale -->
                    <div class="detail-section mt-4">
                        <h5 class="mb-3" style="color: #c71585;">
                            <i class="fas fa-heartbeat me-2"></i>Informații medicale
                        </h5>
                        
                        @php
                            $medicalCharacteristics = [
                                'Vaccinat complet' => 'fa-syringe',
                                'Deparazitat intern' => 'fa-bug',
                                'Deparazitat extern' => 'fa-spider',
                                'Sterilizat/Castrat' => 'fa-scissors',
                                'Microcip implantat' => 'fa-microchip',
                                'Fără boli cronice' => 'fa-heart',
                                'Alergii cunoscute' => 'fa-allergies',
                                'Necesită tratament special' => 'fa-prescription-bottle'
                            ];
                            
                            $activeCharacteristics = $pet->characteristics->pluck('characteristic')->toArray();
                        @endphp
                        
                        <div class="detail-grid">
                            @foreach($medicalCharacteristics as $char => $icon)
                            <div class="pet-detail">
                                <div class="d-flex align-items-center">
                                    <span class="pet-detail-value @if(in_array($char, $activeCharacteristics)) @else text-muted @endif">
                                    <span class="{{ in_array($char, $activeCharacteristics) ? '' : 'text-muted' }}">
                                        {{ $char }}
                                        @if(in_array($char, $activeCharacteristics))
                                        <span class="ms-2"><i class="fas fa-check-circle text-success"></i></span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Buton adopție -->
                    @if(!$pet['is_adopted'])
                    <div class="d-grid mt-4">
                        <a href="{{ route('pet-profile', [$pet->id, 'contact']) }}" 
                          class="btn adopt-btn text-decoration-none">
                            <i class="fas fa-heart me-2"></i>Adoptă-mă
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>
@endsection