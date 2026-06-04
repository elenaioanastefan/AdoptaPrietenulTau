@extends('layouts.master')
@section('title', 'Adoptă Un Prieten')

@section('head')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('/css/home.css') }}">
    <style>
        :root {
            --primary-pink: #FF6B9D;
            --secondary-pink: #FFB6C1;
            --dark-pink: #C71585;
            --light-pink: #FFF0F5;
            --lighter-pink: #FFF9FB;
        }
        
        .filter-section {
            background: linear-gradient(135deg, var(--light-pink), white);
            padding: 2rem 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(199, 21, 133, 0.1);
        }
        
        .filter-section::before {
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
        
        .filter-container {
            position: relative;
            z-index: 2;
        }
        
        .form-select {
            border-radius: 20px;
            border: 2px solid var(--secondary-pink);
            padding: 0.6rem 1.2rem;
            background-color: var(--lighter-pink);
            color: #555;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .form-select:focus {
            border-color: var(--primary-pink);
            box-shadow: 0 0 0 0.25rem rgba(255, 107, 157, 0.25);
            background-color: white;
        }
        
        .btn-pink {
            background-color: var(--primary-pink);
            border-color: var(--primary-pink);
            color: white;
            border-radius: 20px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-pink:hover {
            background-color: var(--dark-pink);
            border-color: var(--dark-pink);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(199, 21, 133, 0.2);
        }
        
        .btn-outline-pink {
            border: 2px solid var(--primary-pink);
            color: var(--primary-pink);
            border-radius: 20px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            background-color: white;
        }
        
        .btn-outline-pink:hover {
            background-color: var(--light-pink);
            border-color: var(--dark-pink);
            color: var(--dark-pink);
            transform: translateY(-2px);
        }
        
        .pets-container {
            padding: 4rem 0;
            background-color: #f8f9fa;
        }
        
        .pet-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(199, 21, 133, 0.1);
            transition: all 0.3s ease;
            margin-bottom: 2rem;
            height: 100%;
            border: none;
        }
        
        .pet-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(199, 21, 133, 0.2);
        }
        
        .pet-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .pet-card:hover .pet-image {
            transform: scale(1.05);
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--dark-pink);
            margin-bottom: 1rem;
        }
        
        .badge {
            font-size: 0.8rem;
            padding: 0.5rem 0.8rem;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .bg-secondary {
            background-color: var(--secondary-pink) !important;
        }
        
        .bg-success {
            background-color: var(--primary-pink) !important;
        }
        
        .bg-danger {
            background-color: var(--dark-pink) !important;
        }
        
        .no-pets-message {
            text-align: center;
            padding: 3rem;
            color: var(--dark-pink);
            font-size: 1.5rem;
            background-color: var(--light-pink);
            border-radius: 20px;
            margin: 2rem 0;
        }
        
        .filter-label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--dark-pink);
            font-weight: 500;
            font-size: 0.9rem;
            padding-left: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .filter-section {
                padding: 1.5rem 0;
            }
            
            .form-select, .btn-pink {
                margin-bottom: 0.8rem;
            }
            
            .pet-card {
                max-width: 350px;
                margin-left: auto;
                margin-right: auto;
            }
        }
    </style>
@endsection

@section('content')
<section class="filter-section">
    <div class="container filter-container">
        <form method="GET" action="{{ route('filter-pets') }}" class="row g-3 align-items-end">
            <!-- Animal Type Filter -->
            <div class="col-md-2 col-6">
                <label class="filter-label">Tip animal</label>
                <select name="animal_type" class="form-select">
                    <option value="">Toate</option>
                    <option value="Cățel" {{ request('animal_type') == 'Cățel' ? 'selected' : '' }}>Căței</option>
                    <option value="Pisică" {{ request('animal_type') == 'Pisică' ? 'selected' : '' }}>Pisici</option>
                    <option value="Pasăre" {{ request('animal_type') == 'Pasăre' ? 'selected' : '' }}>Pasăre</option>
                    <option value="Pește" {{ request('animal_type') == 'Pește' ? 'selected' : '' }}>Pește</option>
                    <option value="Iepure" {{ request('animal_type') == 'Iepure' ? 'selected' : '' }}>Iepure</option>
                    <option value="Altul" {{ request('animal_type') == 'Altul' ? 'selected' : '' }}>Altul</option>
                </select>
            </div>

            <!-- Gender Filter -->
            <div class="col-md-2 col-6">
                <label class="filter-label">Gen</label>
                <select name="gender" class="form-select">
                    <option value="">Toate</option>
                    <option value="Mascul" {{ request('gender') == 'Mascul' ? 'selected' : '' }}>Mascul</option>
                    <option value="Femelă" {{ request('gender') == 'Femelă' ? 'selected' : '' }}>Femelă</option>
                </select>
            </div>

            <!-- Age Filter -->
            <div class="col-md-2 col-6">
                <label class="filter-label">Vârstă</label>
                <select name="age" class="form-select">
                    <option value="">Toate</option>
                    <option value="Pui" {{ request('age') == 'Pui' ? 'selected' : '' }}>Pui</option>
                    <option value="Tânăr" {{ request('age') == 'Tânăr' ? 'selected' : '' }}>Tânăr</option>
                    <option value="Adult" {{ request('age') == 'Adult' ? 'selected' : '' }}>Adult</option>
                    <option value="Senior" {{ request('age') == 'Senior' ? 'selected' : '' }}>Senior</option>
                </select>
            </div>

            <!-- Availability Filter -->
            <div class="col-md-2 col-6">
                <label class="filter-label">Disponibilitate</label>
                <select name="is_adopted" class="form-select">
                    <option value="">Toate</option>
                    <option value="0" {{ request('is_adopted') === '0' ? 'selected' : '' }}>Disponibil</option>
                    <option value="1" {{ request('is_adopted') === '1' ? 'selected' : '' }}>Adoptat</option>
                </select>
            </div>
            
            <!-- City Filter -->
            <div class="col-md-2 col-6">
                <label class="filter-label">Oraș</label>
                <select name="city" class="form-select">
                    <option value="">Toate</option>
                    @foreach($cities as $city)
                        <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>
                            {{ $city }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Submit Button -->
            <div class="col-md-2 col-6">
                <button type="submit" class="btn btn-pink w-100">
                    <i class="fas fa-filter me-2"></i> Filtrează
                </button>
            </div>
        </form>
    </div>
</section>

<section class="pets-container">
    <div class="container">
        <div class="row">
            @forelse ($pets as $pet)
                @if(empty($pet->description) || empty($pet->pet_image))
                    @continue
                @endif
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card pet-card">
                        <img src="{{ isset($pet['pet_image']) ? asset('uploads/' . $pet['pet_image']) : asset('images/paw.png') }}" 
                            alt="{{ $pet['pet_image'] ?? 'Default Pet Image' }}" 
                            class="card-img-top pet-image">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $pet->pet_name }}</h5>
                            <div class="mb-3">
                                <span class="badge bg-secondary">{{ $pet['animal_type'] }}</span>
                                <span class="badge bg-secondary">{{ $pet->gender }}</span>
                                <span class="badge bg-secondary">{{ $pet->age }}</span>
                                <span class="badge bg-secondary">{{ $pet->city }}</span>
                                <span class="badge {{ $pet['is_adopted'] ? 'bg-danger' : 'bg-success' }}">
                                    {{ $pet['is_adopted'] ? 'Adoptat' : 'Disponibil' }}
                                </span>
                            </div>
                            <div class="mt-auto">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('pet-profile', [$pet->id, 'profile']) }}" class="btn btn-pink">
                                        <i class="fas fa-paw me-2"></i> Profil
                                    </a>
                                    <a href="{{ route('pet-profile', [$pet->id, 'contact']) }}" class="btn btn-outline-pink">
                                        <i class="fas fa-envelope me-2"></i> Contact
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="no-pets-message">
                        <i class="fas fa-paw fa-3x mb-3" style="color: var(--primary-pink);"></i>
                        <h3>Nu s-au găsit animale cu filtrele selectate.</h3>
                        <p class="mt-3">Încearcă să modifici criteriile de filtrare sau <a href="{{ route('filter-pets') }}" style="color: var(--dark-pink); font-weight: 600;">vezi toate animalele</a>.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<script src="{{ asset('js/filter-pet.js') }}"></script>
@endsection