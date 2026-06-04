<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autentificare</title>
    <link rel="shortcut icon" href="./images/logo2.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="./css/authentication.css">
    <link rel="stylesheet" href="./css/index.css">
</head>

<body>

    <div class="login-container d-md-flex">
        <div class="login-image login"></div>
        <div class="authentication-container">
            <h1 class="title">Autentificare</h1>
            <p class="mb-4">Introdu credențialele tale.</p>
        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />
            <form method="POST" action="{{ route('login') }}" class="pt-4">
            @csrf
                            <!-- Email Address -->
                            <div class="form-floating">
                <x-text-input id="floatingEmail" class="form-control"  type="email" name="email" :value="old('email')" autofocus />
                    <label for="floatingEmail">Adresă email</label>
                    <span class="text-danger fst-italic d-none" id="emailSpan">Introdu o adresă de email validă</span>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>


                <div class="form-floating">
                    <span class="password-show-toggle toggle-btn"><span class="uil"></span></span>
                    <x-text-input id="password" class="form-control floatingPassword"
                                type="password"
                                name="password"
                                autocomplete="current-password" />
                    <label for="floatingPassword">Parolă</label>
                    <span class="text-danger fst-italic d-none" id="passwordSpan">Introdu o parolă validă</span>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="d-flex justify-content-between">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember" >
                        <label for="remember" class="form-check-label">Ține-mă minte</label>
                    </div>
                </div>

                <div class="d-grid mb-4">
                    <x-primary-button id="loginBtn" type="submit" class="btn btn-primary" style="background-color: #FF6B9D; border-color: #FF6B9D;">{{ __('Autentificare') }}</x-primary-button>
                </div>

                <div class="mb-2">Nu ai încă un cont? <a href="./register" style="color: #C71585;">Înregistrare</a></div>
                <div class="mb-2">Întoarce-te <a href="index.php" style="color: #C71585;">Acasă</a></div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    <script src="js/togglePasswordVisibility.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.min.js"></script>

    <script src="js/validation.js"></script>
    <script src="js/login.js"></script>

</body>

</html>
