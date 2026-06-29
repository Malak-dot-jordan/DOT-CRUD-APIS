<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>reHOPE - Login</title>
    <style>
        :root {    --primary-color: #663366;    --primary-dark: #552855;    --text-color: #333333;    --light-gray: #f5f5f5;}

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background-color: var(--light-gray);
        }

        .navbar {
            background-color: var(--primary-color);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo-img {
            height: 40px;
            width: auto;
            object-fit: contain;
            margin-right: 0.5rem;
        }

        .logo span {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            font-size: 1rem;
        }

        .nav-link.active {
            font-weight: bold;
        }

        .nav-link i {
            margin-left: 5px;
            font-size: 1.2rem;
            vertical-align: middle;
        }

        .nav-link.active i {
            color: white;
        }

        .login-container {    display: flex;    max-width: 1200px;    min-height: 800px;    margin: 4rem auto;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .login-form {
            flex: 1;
            padding: 5rem 3rem;
            display: flex;
            flex-direction: column;
            gap: 2rem;
            justify-content: center;
        }

        .logo-text {    color: var(--primary-color);    font-size: 4rem;    font-weight: 900;    margin: -20rem 0 1rem 4rem;    transform: translateX(40px);}

        .form-group {
            position: relative;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid var(--primary-color);
            border-radius: 25px;
            font-size: 1rem;
            color: var(--text-color);
            outline: none;
        }

        .form-group input::placeholder {
            color: #999;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.9rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-color);
        }

        .forgot-password {
            color: var(--primary-color);
            text-decoration: none;
        }

        .login-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 1rem;
            border-radius: 25px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .login-btn:hover {
            background-color: var(--primary-dark);
        }

        .create-account {
            text-align: center;
            font-size: 0.9rem;
            color: var(--text-color);
        }

        .create-link {
            color: var(--primary-color);
            text-decoration: none;
            margin-left: 0.5rem;
        }

        .image-container {
            flex: 1;
            background-color: #f8f8f8;
        }

        .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>

</head>
<body>
<!-- Session Status -->
<x-auth-session-status class="mb-4" :status="session('status')" />

<form method="POST" action="{{ route('login') }}">
    @csrf
    <nav class="navbar">
        <div class="logo">
            <img src="img/img8.jpg" alt="reHOPE" class="logo-img">
            <span>reHOPE</span>
        </div>
        <div class="nav-links">
            <a href="{{ Route('welcome') }}" class="nav-link active">Home</a>
            <a href="{{Route('Prosthetics')}}" class="nav-link">Prosthetics</a>
            <a href="{{ Route('stories') }}" class="nav-link">Stories</a>
            <a href="mailto:rehope.20gmail.com" class="nav-link">Support</a>
            <a href="{{ Route('login') }}" class="nav-link active">Log in <i class="fas fa-user-circle"></i></a>
        </div>
    </nav>

    <div class="login-container">
        <div class="login-form">
            <h1 class="logo-text">reHOPE</h1>
            <!-- Email Address -->
            <div class="form-group">
                <x-text-input id="email"  placeholder="example@example.com" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
            <!-- Password -->

            <div class="form-group">
                <x-text-input id="password" class="block mt-1 w-full"
                              type="password"
                              name="password"
                              required autocomplete="current-password"
                              placeholder="Password"/>

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" id="remember" name="remember">
                    <span>{{ __('Remember me') }}</span>
                </label>
                <a href="{{ route('password.request') }}" class="forgot-password">{{ __('Forgot your password?') }}</a>
            </div>
            <button class="login-btn"> {{ __('Log in') }}</button>

            <div class="create-account">
                <span>Don't have an account?</span>
                <a href="{{ Route('register') }}" class="create-link">Create an account</a>
            </div>
        </div>
        <div class="image-container">
            <img src="img/img.PNG" alt="Prosthetic hand">
        </div>
    </div>

    <script src="index.js"></script>
</form>
</body>
</html>
