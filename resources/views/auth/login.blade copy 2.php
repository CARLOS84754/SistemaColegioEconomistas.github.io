<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('auth/css/styles.css') }}">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Login - Colegio de Economistas</title>
</head>

<body>
    <div class="l-form">
        <div class="shape1"></div>
        <div class="shape2"></div>
        <div class="form">
            <img src="{{asset('auth/img/fondo.jpeg')}}" alt="Fondo" class="form__img">
            <form action="{{ route('login') }}" class="form__content" method="POST">
                @csrf
                <h1 class="form__title">Inicia Sesión</h1>

                <!-- Email Field -->
                <!-- Email Field -->
                <div class="form__div">
                    <div class="form__icon">
                        <i class='bx bx-envelope'></i>
                    </div>
                    <div class="form__div-input">
                        <label for="email" class="form__label">Correo Electrónico</label>
                        <input type="email" name="email" 
                               class="form__input @error('email') is-invalid @enderror" 
                               value="{{ old('email') }}" required>
                    </div>
                    <br>
                    @error('email')
                        <span class="form__error" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                

                <br>
                <!-- Password Field -->
                <div class="form__div">
                    <div class="form__icon">
                        <i class='bx bx-lock'></i>
                    </div>
                    <div class="form__div-input">
                        <label for="password" class="form__label">Contraseña</label>
                        <input type="password" name="password"
                            class="form__input @error('password') is-invalid @enderror" required>
                    </div>
                    <br>
                    @error('password')
                        <span class="form__error" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <a href="{{ route('password.request') }}" class="form__forgot">¿Olvidaste tu contraseña?</a>
                <button type="submit" class="form__button">Iniciar Sesión</button>
            </form>
        </div>
    </div>
    <script src="{{ asset('auth/js/main.js') }}"></script>
</body>

</html>
