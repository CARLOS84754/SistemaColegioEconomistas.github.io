<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Colegio de Economistas</title>
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <style>
        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #9c4f02 50%, #f8f9fa 50%);
            overflow: hidden;
        }

        .container {
            display: flex;
            width: 80%;
            max-width: 1200px;
            height: 80vh;
            background: #fff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            border-radius: 15px;
            overflow: hidden;
        }

        /* Left Side: Image Section */
        .container__image {
            flex: 1;
            background: url('https://images.pexels.com/photos/6771882/pexels-photo-6771882.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1') no-repeat center center/cover;
        }

        /* Right Side: Form Section */
        .container__form {
            flex: 1;
            padding: 3rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .form__title {
            font-size: 2rem;
            color: #ae6108;
            margin-bottom: 2rem;
            font-weight: bold;
        }

        .form__content {
            width: 100%;
            max-width: 350px;
        }

        .form__div {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form__icon {
            position: absolute;
            top: 50%;
            left: 10px;
            transform: translateY(-50%);
            font-size: 1.5rem;
            color: #de861b;
        }

        .form__input {
            width: 100%;
            padding: 0.75rem 1rem;
            padding-left: 2.5rem;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            transition: border 0.3s ease;
        }

        .form__input:focus {
            border-color: #ca7805;
        }

        .form__error {
            font-size: 0.85rem;
            color: #e63946;
            margin-top: 0.3rem;
        }

        .form__button {
            display: block;
            width: 100%;
            background-color: #dc850b;
            color: #fff;
            border: none;
            padding: 0.75rem;
            font-size: 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .form__button:hover {
            background-color: #f19f10;
            transform: translateY(-3px);
        }

        /* Logo and Name Section */
        .logo-container {
            width: 100%;
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            justify-content: center;
        }

        .logo-container img {
            width: 40px;
            height: auto;
            margin-right: 15px;
        }

        .logo-container h5 {
            color: #7c4404;
            font-size: 1.2rem;
            margin-top: 10px;
            font-weight: bold;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                height: auto;
            }

            .container__image {
                height: 200px;
            }

            .container__form {
                padding: 2rem 1rem;
            }

            .form__title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Left Side: Image -->
        <div class="container__image"></div>

        <!-- Right Side: Form -->
        <div class="container__form">
            <div class="logo-container">
                <img src="{{asset('auth/img/logo.png')}}" alt="Logo Colegio de Economistas de Puno">
                <h5>Colegio de <br>Economistas de Puno</h5>
            </div>
            <form action="{{ route('register') }}" method="POST" class="form__content">
                @csrf
                <h1 class="form__title">Registro de Cuenta</h1>

                <!-- Name Field -->
                <div class="form__div">
                    <i class='bx bx-user form__icon'></i>
                    <input type="text" name="name" class="form__input @error('name') is-invalid @enderror"
                        placeholder="Nombre Completo" value="{{ old('name') }}" required>
                    @error('name')
                        <span class="form__error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Email Field -->
                <div class="form__div">
                    <i class='bx bx-envelope form__icon'></i>
                    <input type="email" name="email" class="form__input @error('email') is-invalid @enderror"
                        placeholder="Correo Electrónico" value="{{ old('email') }}" required>
                    @error('email')
                        <span class="form__error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password Field -->
                <div class="form__div">
                    <i class='bx bx-lock form__icon'></i>
                    <input type="password" name="password" class="form__input @error('password') is-invalid @enderror"
                        placeholder="Contraseña" required>
                    @error('password')
                        <span class="form__error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Confirm Password Field -->
                <div class="form__div">
                    <i class='bx bx-lock form__icon'></i>
                    <input type="password" name="password_confirmation" class="form__input"
                        placeholder="Confirmar Contraseña" required>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="form__button">Registrar Cuenta</button>
            </form>
        </div>
    </div>
</body>

</html>
