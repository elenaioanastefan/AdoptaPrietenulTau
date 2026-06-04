@extends('layouts.main')
@section('title','Autentificare')

@section('head')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <style>
        :root {
            --primary-pink: #FF6B9D;
            --secondary-pink: #FFB6C1;
            --dark-pink: #C71585;
            --light-pink: #FFF0F5;
            --lighter-pink: #FFF9FB;
        }
        
        .login-container {
            min-height: 100vh;
            background: var(--light-pink);
        }
        
        .login-image {
            background: linear-gradient(135deg, var(--dark-pink), var(--primary-pink));
            background-size: cover;
            position: relative;
        }
        
        .login-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('/images/pets-bg.png') center/cover no-repeat;
            opacity: 0.15;
        }
        
        .authentication-container {
            max-width: 450px;
            padding: 3rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(199, 21, 133, 0.1);
            margin: 2rem auto;
        }
        
        .title {
            color: var(--dark-pink);
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-align: center;
        }
        
        .subtitle {
            color: #6c757d;
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .form-floating {
            margin-bottom: 1.5rem;
        }
        
        .form-control {
            border: 1px solid var(--secondary-pink);
            padding: 1rem 1.25rem;
            border-radius: 10px;
            height: auto;
        }
        
        .form-control:focus {
            border-color: var(--primary-pink);
            box-shadow: 0 0 0 0.25rem rgba(255, 107, 157, 0.25);
        }
        
        .password-show-toggle {
            color: var(--dark-pink);
            right: 15px;
            top: 18px;
            cursor: pointer;
            z-index: 5;
        }
        
        .btn-login {
            background: linear-gradient(135deg, var(--primary-pink), var(--dark-pink));
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(199, 21, 133, 0.3);
        }
        
        .form-check-input:checked {
            background-color: var(--primary-pink);
            border-color: var(--primary-pink);
        }
        
        .footer-links {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .footer-links a {
            color: var(--dark-pink);
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            margin: 0 10px;
        }
        
        .footer-links a:hover {
            color: var(--primary-pink);
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .login-image {
                display: none;
            }
            
            .authentication-container {
                margin: 1rem;
                padding: 2rem;
            }
        }
    </style>
@endsection

@section('content')
<div class="login-container d-flex align-items-center justify-content-center">
    <div class="login-image login d-none d-lg-flex col-lg-6"></div>
    <div class="col-12 col-lg-6 d-flex align-items-center justify-content-center">
        <div class="authentication-container">
            <h1 class="title">Bine ai revenit!</h1>
            <p class="subtitle">Introdu credențialele pentru a accesa contul</p>

            <form action="#" class="pt-2">
                <div class="form-floating">
                    <input type="email" class="form-control" id="floatingEmail" placeholder="name@example.com">
                    <label for="floatingEmail">Adresă email</label>
                    <span class="text-danger fst-italic d-none" id="emailSpan">Introdu o adresă de email validă.</span>
                </div>

                <div class="form-floating position-relative">
                    <span class="password-show-toggle toggle-btn"><span class="uil"></span></span>
                    <input type="password" class="form-control floatingPassword" id="floatingPassword" placeholder="Parola">
                    <label for="floatingPassword">Parolă</label>
                    <span class="text-danger fst-italic d-none" id="passwordSpan">Minim 8 caractere și un număr.</span>
                </div>

                <div class="d-flex justify-content-between mb-4 mt-2">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember">
                        <label for="remember" class="form-check-label">Ține-mă minte</label>
                    </div>
                    <a href="#" class="text-end">Ai uitat parola?</a>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" id="loginBtn" class="btn btn-login py-2">Autentificare</button>
                </div>

                <div class="footer-links">
                    <a href="./register">Înregistrare</a>
                    <span class="text-muted">|</span>
                    <a href="/">Pagina principală</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/togglePasswordVisibility.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.min.js"></script>
    <script src="{{asset('/js/validation.js')}}"></script>
    <script src="{{asset('/js/login.js')}}"></script>
@endsection