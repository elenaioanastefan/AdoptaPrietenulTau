@extends('layouts.master')
@section('title', 'Contact')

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
        
        .contact-hero {
            background: linear-gradient(135deg, var(--light-pink), white);
            padding: 5rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .contact-hero::before {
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
        
        .contact-hero::after {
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
        
        .contact-container {
            background-color: white;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(199, 21, 133, 0.1);
            padding: 3rem;
            position: relative;
            z-index: 2;
            max-width: 900px;
            margin: 0 auto;
        }
        
        .contact-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark-pink);
            margin-bottom: 1.5rem;
            position: relative;
            display: block;
            text-align: center;
        }
        
        .contact-title::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-pink), var(--secondary-pink));
        }
        
        .contact-content-wrapper {
            margin-top: 2rem; /* Added to push content down */
        }
        
        .contact-content {
            display: flex;
            align-items: flex-start;
        }
        
        .contact-details {
            padding-right: 3rem;
            flex: 1;
            margin-top: 1.5rem; /* Added to push details down */
        }
        
        .details {
            margin-bottom: 2rem;
            display: flex;
            align-items: flex-start;
        }
        
        .details i {
            font-size: 1.5rem;
            color: var(--primary-pink);
            margin-right: 1.5rem;
            margin-top: 0.3rem;
        }
        
        .details .topic {
            font-weight: 600;
            color: var(--dark-pink);
            margin-bottom: 0.5rem;
        }
        
        .right-side {
            flex: 1;
        }
        
        .right-side .topic-text {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--dark-pink);
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .right-side p {
            color: #555;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .input-box {
            margin-bottom: 1.5rem;
        }
        
        .input-box input,
        .input-box textarea {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .input-box input:focus,
        .input-box textarea:focus {
            border-color: var(--primary-pink);
            box-shadow: 0 0 0 0.25rem rgba(255, 107, 157, 0.25);
            outline: none;
        }
        
        .message-box textarea {
            height: 150px;
            resize: none;
        }
        
        .submit-btn {
            background: linear-gradient(135deg, var(--primary-pink), var(--secondary-pink));
            border: none;
            color: white;
            padding: 0.8rem 2.5rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 8px;
            display: block;
            margin: 0 auto;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 107, 157, 0.3);
        }
        
        .submit-btn:hover {
            background: linear-gradient(135deg, var(--dark-pink), var(--primary-pink));
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(199, 21, 133, 0.4);
        }
        
        .form-container {
            max-width: 500px;
            margin: 0 auto;
        }
        
        @media (max-width: 768px) {
            .contact-title {
                font-size: 2rem;
            }
            
            .contact-content {
                flex-direction: column;
            }
            
            .contact-details {
                padding-right: 0;
                margin-bottom: 3rem;
                width: 100%;
                margin-top: 1rem;
            }
            
            .contact-container {
                padding: 2rem;
            }
        }
    </style>
@endsection

@section('content')

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<section class="contact-hero">
    <div class="container">
        <div class="contact-container">
            <h1 class="contact-title">Contact</h1>
            
            <div class="contact-content-wrapper"> <!-- Added wrapper div -->
                <div class="contact-content">
                    <div class="contact-details">
                        <div class="address details">
                            <i class="fas fa-map-marker-alt"></i>
                            <div class="info">
                                <div class="topic">Adresă</div>
                                <div class="text">Splaiul Independenței, 290</div>
                            </div>
                        </div>
                        <div class="phone details">
                            <i class="fas fa-phone-alt"></i>
                            <div class="info">
                                <div class="topic">Telefon</div>
                                <div class="text">+40 753 049 834</div>
                            </div>
                        </div>
                        <div class="email details">
                            <i class="fas fa-envelope"></i>
                            <div class="info">
                                <div class="topic">Email</div>
                                <div class="text">AdoptaUnPrieten@gmail.com</div>
                            </div>
                        </div>
                    </div>
                    <div class="right-side">
                        <div class="topic-text">Trimite-ne un mesaj</div>
                        <p>Dacă aveți întrebări sau nelămuriri, ne puteți contacta trimițându-ne un mesaj. Va fi o plăcere să vă ajutăm.</p>
                        <div class="form-container">
                            @if(request()->get('sent') == 1)
                                <div class="alert alert-success mt-3 text-center">
                                    Mesajul tău a fost trimis cu succes!
                                </div>
                            @endif
                            <form action="https://submit-form.com/5jFHk7Rn4">
                                <input
                                    type="hidden"
                                    name="_redirect"
                                    value="127.0.0.1:8000/contact?sent=1"
                                />
                                <div class="input-box">
                                    @if (Auth::check())
                                    <input type="text" placeholder="Introdu numele tău" name="name" value="{{ $user->fname }} {{ $user->lname }}" required>
                                    @else
                                    <input type="text" placeholder="Introdu numele tău" name="name" required>
                                    @endif
                                </div>
                                <div class="input-box">
                                    @if (Auth::check())
                                    <input type="email" placeholder="Introdu email-ul tău" name="email" value="{{ $user->email }}" required>
                                    @else
                                    <input type="email" placeholder="Introdu email-ul tău" name="email" required>
                                    @endif
                                </div>
                                <div class="input-box message-box">
                                    <textarea placeholder="Introdu mesajul tău" name="message" required></textarea>
                                </div>
                                <button type="submit" class="submit-btn">Trimite</button>
                            </form>
                            
                            <div id="successMessage" style="display: none;" class="alert alert-success mt-3 text-center">Mesajul tău a fost trimis cu succes!</div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

<!-- @section('js')
<script>
    document.getElementById('contactForm').addEventListener('submit', function(event) {
        event.preventDefault();

        var formData = new FormData(this);

        fetch(this.action, {  // action este deja endpoint-ul formspark
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (response.ok) {
                return response.json(); // formspark răspunde JSON?
            }
            throw new Error('Eroare la trimiterea formularului');
        })
        .then(data => {
            // formspark nu returnează un câmp success clar în doc? 
            // Vom presupune că răspunsul OK e semn de succes
            document.getElementById('successMessage').style.display = 'block';
            document.getElementById('contactForm').reset();

            setTimeout(() => {
                document.getElementById('successMessage').style.display = 'none';
            }, 5000);
        })
        .catch(error => {
            console.error('Eroare:', error);
            alert('A apărut o eroare la trimiterea mesajului. Vă rugăm să încercați din nou.');
        });
    });
</script>

@endsection -->