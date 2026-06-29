
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>reHOPE - Sign Up</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{--    <link rel="stylesheet" href="{{ asset('styles.css') }} " type="text/css">--}}
</head>
<body>
<form method="POST" action="{{ route('register') }}">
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
            <a href="{{ Route('login') }}" class="nav-link active">Log in<i class="fas fa-user-circle"></i></a>
        </div>
    </nav>

    <div class="signup-container">
        <div class="signup-form">
            <h1 class="logo-text">reHOPE</h1>

            <!-- Name -->
            <div class="form-group">
                <x-text-input id="name" class="block mt-1 w-full" placeholder="Name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />

                <!-- Email Address -->
            </div>
            <div class="form-group">
                {{--            <x-input-label for="email" :value="__('Email')" />--}}
                <x-text-input id="email"  placeholder="Email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
            <!-- Password -->

            <div class="form-group">
                <x-text-input id="password" placeholder="Password" class="block mt-1 w-full"
                              type="password" name="password"
                              required autocomplete="new-password" />

            </div>
            <!-- Confirm Password -->
            <div class="form-group">

                <x-text-input  id="password_confirmation" class="block mt-1 w-full"
                               type="password" placeholder="Confirm Password"
                               name="password_confirmation" required autocomplete="new-password" />

                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            {{--role--}}
            <div class="form-group" >
                <select id="userType" class="user-type" name="role">
                    <option value="">-- Select Role --</option>
                    <option value="patient">Patient</option>
                    <option value="doctor">Doctor</option>
{{--                    <option value="volunteer">Volunteer</option>--}}
                    <option value="company">Company/Volunteer</option>

                </select>
            </div>
            <button class="signup-btn">   {{ __('Sign Up') }}</button>
            <div class="login-link">
                <span>Already have an account?</span>
                <a href="{{ Route('login') }}" class="login">login</a>

            </div>
        </div>

        <div class="image-container">
            <img src="img/img.PNG" alt="Prosthetic hand">
        </div>
    </div>
</form>
</body>
</html>
