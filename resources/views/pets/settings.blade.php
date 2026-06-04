@extends('layouts.sidebar')
@section('title','Setări')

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
        
        #content {
            background-color: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(199, 21, 133, 0.1);
            margin-bottom: 2rem; /* Adăugat pentru spațiere corectă */
        }
        
        .settings-section {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background-color: var(--light-pink);
            border-radius: 10px;
            border-left: 4px solid var(--primary-pink);
        }
        
        h3.fw-bold {
            color: var(--dark-pink);
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 10px;
        }
        
        h3.fw-bold::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-pink), var(--secondary-pink));
        }
        
        .form-label {
            font-weight: 500;
            color: var(--dark-pink);
        }
        
        .form-control {
            border: 1px solid var(--secondary-pink);
            padding: 0.5rem 1rem;
        }
        
        .form-control:focus {
            border-color: var(--primary-pink);
            box-shadow: 0 0 0 0.25rem rgba(255, 107, 157, 0.25);
        }
        
        .btn-primary {
            background-color: var(--primary-pink);
            border-color: var(--primary-pink);
        }
        
        .btn-primary:hover {
            background-color: var(--dark-pink);
            border-color: var(--dark-pink);
        }
        
        .btn-success {
            background-color: #28a745;
        }
        
        .btn-danger {
            background-color: #dc3545;
        }
        
        #toggleConfirmEye,
        #toggleCurrentEye {
            position: absolute;
            top: 43px;
            right: 23px;
            color: var(--dark-pink);
            cursor: pointer;
        }
        
        .modal-header {
            background-color: var(--light-pink);
            border-bottom: none;
        }
        
        .modal-title {
            color: var(--dark-pink);
        }
        
        .text-danger {
            color: var(--dark-pink) !important;
        }
        
        .alert-success {
            background-color: rgba(40, 167, 69, 0.2);
            border-color: rgba(40, 167, 69, 0.3);
            color: #155724;
        }
        
        /* Adăugat pentru a asigura spațierea corectă */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .main-content {
            flex: 1;
        }
        
        @media (max-width: 768px) {
            #content {
                padding: 1rem;
            }
            
            .settings-section {
                padding: 1rem;
            }
        }
    </style>
@endsection

@section('content')
<div class="main-content"> <!-- Adăugat div wrapper pentru conținutul principal -->
    <div id="content" class="container-fluid">
        @if (session('status') === 'password-updated')
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Succes! </strong>Parola a fost actualizată cu succes
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Închide"></button>
            </div>
        @endif
        
        <!-- Secțiunea Parolă -->
        <div class="settings-section">
            <h3 class="fw-bold">Parolă</h3>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
            <form class="row g-3 flex-column" action="{{ route('settings.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="col-md-6 position-relative" id="current-password-container">
                    <label for="current_password" class="form-label">Parola curentă</label>
                    <input type="password" readonly class="form-control" id="current_password" name="current_password" autocomplete="current-password">
                    <i class="fa-solid fa-eye-slash" id="toggleCurrentEye"></i>
                    <span class="text-danger fst-italic d-none">Vă rugăm să introduceți parola curentă</span>
                </div>
                <div class="col-md-6 position-relative" id="new-password-container">
                    <label for="password" class="form-label">Parolă nouă</label>
                    <input type="password" readonly class="form-control" id="password" name="password" autocomplete="new-password">
                    <span class="text-danger fst-italic d-none">Parola trebuie să conțină
                        <ul>
                            <li>minimum 8 caractere</li>
                            <li>cel puțin o literă mică</li>
                            <li>cel puțin o literă mare</li>
                            <li>cel puțin un caracter special</li>
                            <li>cel puțin o cifră</li>
                        </ul>
                    </span>
                </div>
                <div class="col-md-6 position-relative" id="confirm-password-container">
                    <label for="password_confirmation" class="form-label">Confirmă parola</label>
                    <input type="password" readonly class="form-control" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
                    <i class="fa-solid fa-eye-slash" id="toggleConfirmEye"></i>
                    <span class="text-danger fst-italic d-none">Parolele nu coincid</span>
                </div>
                <div class="col-12">
                    <button class="btn btn-primary" id="passEditBtn">Editează</button>
                    <button class="btn btn-primary" id="passCancelBtn" name="cancelButton">Anulează</button>
                    <button type="submit" class="btn btn-success" id="passUpdateBtn">Actualizează</button>
                </div>
            </form>
        </div>

        <!-- Secțiunea Ștergere Cont -->
        <div class="settings-section">
            <h3 class="fw-bold">Ștergere cont</h3>
            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            <p class="col-md-6">Odată ce contul tău este șters, toate datele și resursele asociate vor fi eliminate permanent. Înainte de a șterge contul, te rugăm să descarci orice informație pe care dorești să o păstrezi.</p>
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#dangerModal">
                Șterge contul
            </button>
        </div>
    </div>
</div> <!-- Închidere div wrapper main-content -->

{{-- Modal Ștergere --}}
<div class="modal fade" id="dangerModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header border-bottom-0 d-flex flex-column align-items-start pb-0">
        <h5 class="fw-bold">Sigur dorești să ștergi contul?</h5>
        <p class="mb-0">Odată ce contul tău este șters, toate datele și resursele asociate vor fi eliminate permanent. Te rugăm să introduci parola pentru a confirma ștergerea contului.</p>
        </div>
        <form action="{{ route('settings.destroy') }}" method="POST">
            @csrf
            @method('delete')
            <div class="modal-body">
                <div class="mb-3">
                    <label for="del_password" class="form-label">Parolă</label>
                    <input type="password" class="form-control" id="password" name="del_password">
                  </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Anulează</button>
              <button type="submit" class="btn btn-danger">Șterge contul</button>
            </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.1.js"></script>
    <script src="{{asset('/js/validation.js')}}"></script>
    <script src="{{asset('/js/settings.js')}}"></script>
@endsection