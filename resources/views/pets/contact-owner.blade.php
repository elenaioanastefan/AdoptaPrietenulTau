@extends('layouts.master')
@section('title','Contact Proprietar')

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
        
        .contact-container {
            background-color: var(--light-pink);
            padding: 4rem 0;
            min-height: 100vh;
        }
        
        .contact-card {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 15px 30px rgba(199, 21, 133, 0.1);
            max-width: 800px;
            margin: 0 auto;
        }
        
        .contact-title {
            color: var(--dark-pink);
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .contact-title::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-pink), var(--secondary-pink));
        }
        
        .contact-text {
            color: #555;
            margin-bottom: 2rem;
            font-size: 1.1rem;
            line-height: 1.6;
        }
        
        .owner-email {
            background-color: var(--lighter-pink);
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            border-left: 4px solid var(--primary-pink);
        }
        
        .owner-email b {
            color: var(--dark-pink);
        }
        
        .input-box {
            margin-bottom: 1.5rem;
        }
        
        .input-box input,
        .input-box textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid var(--secondary-pink);
            border-radius: 10px;
            background-color: var(--lighter-pink);
            transition: all 0.3s ease;
        }
        
        .input-box input:focus,
        .input-box textarea:focus {
            border-color: var(--primary-pink);
            box-shadow: 0 0 0 0.25rem rgba(255, 107, 157, 0.25);
            background-color: white;
            outline: none;
        }
        
        .message-box textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        .btn-pink {
            background-color: var(--primary-pink);
            border-color: var(--primary-pink);
            color: white;
            border-radius: 10px;
            padding: 0.8rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 1.1rem;
        }
        
        .btn-pink:hover {
            background-color: var(--dark-pink);
            border-color: var(--dark-pink);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(199, 21, 133, 0.2);
        }
        
        .back-link {
            display: inline-block;
            margin-top: 2rem;
            color: var(--primary-pink);
            font-weight: 500;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .back-link:hover {
            color: var(--dark-pink);
            text-decoration: underline;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
            border-radius: 10px;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
            border-radius: 10px;
        }
        
        @media (max-width: 768px) {
            .contact-card {
                padding: 2rem;
            }
            
            .contact-title {
                font-size: 1.8rem;
            }
        }
    </style>
@endsection

@section('content')
<div class="contact-container">
    <div class="container">
        <div class="contact-card">
            <h1 class="contact-title">Contactează proprietarul</h1>
            <p class="contact-text">Dacă vrei să adopți acest animăluț, completează formularul de mai jos pentru a trimite un mesaj proprietarului.</p>
            
            <div class="owner-email">
                <b>Email proprietar: </b> 
                {{ $pet->owner->email ?? 'N/A' }}
            </div>
            
            <div class="alert alert-success" style="display:none;" id="successMessage">
                <i class="fas fa-check-circle me-2"></i> Mesajul tău a fost trimis cu succes! Îți mulțumim pentru contact.
            </div>
            
            <div class="alert alert-danger" style="display:none;" id="errorMessage">
                <i class="fas fa-exclamation-circle me-2"></i> A apărut o eroare la trimiterea mesajului. Încearcă din nou.
            </div>
            @if(request()->get('sent') == 1)
                <div class="alert alert-success mt-3 text-center">
                    Mesajul tău a fost trimis cu succes!
                </div>
            @endif
            <form action="https://submit-form.com/5jFHk7Rn4">
                @csrf
                
                <input
                    type="hidden"
                    name="_redirect"
                    value="127.0.0.1:8000/pet-profile/{{ $pet['id'] }}/contact?sent=1"
                />
                <input type="hidden" name="Pet Name" value="{{ $pet['pet_name'] ?? 'Unknown Pet' }}">
                <input type="hidden" name="Pet ID" value="{{ $pet['id'] ?? 'Unknown Pet' }}">
                
                <div class="input-box">
                    @if (Auth::check())
                    <input type="text" placeholder="Introdu numele tău" name="name" value="{{ Auth::user()->fname }} {{ Auth::user()->lname }}" required>
                    @else
                    <input type="text" placeholder="Introdu numele tău" name="name" required>
                    @endif
                </div>
                
                <div class="input-box">
                    @if (Auth::check())
                    <input type="email" placeholder="Introdu email-ul tău" name="email" value="{{ Auth::user()->email }}" required>
                    @else
                    <input type="email" placeholder="Introdu email-ul tău" name="email" required>
                    @endif
                </div>
                
                <div class="input-box">
                    <input type="text" placeholder="Numele animalului" value="{{ $pet['pet_name'] ?? 'Unknown Pet' }}" readonly>
                </div>
                
                <div class="input-box">
                   <input type="text" placeholder="Subiect mesaj" name="subject" required>
                </div>
                
                <div class="input-box message-box">
                    <textarea placeholder="Introdu mesajul tău..." name="message" required></textarea>
                </div>
                
                <button type="submit" class="btn btn-pink">
                    <i class="fas fa-paper-plane me-2"></i> Trimite mesaj
                </button>

                
                <a href="/" class="back-link">
                    <i class="fas fa-arrow-left me-2"></i> Înapoi la pagina principală
                </a>
            </form>
        </div>
    </div>
</div>


@endsection