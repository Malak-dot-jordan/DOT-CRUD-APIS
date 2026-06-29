@php
    use App\Models\Event;

    $eventsForNotifications = Event::with('user')
        ->where('status', 'approved')
        ->whereHas('user', fn($q) => $q->where('role', '!=', 'admin'))
        ->orderBy('event_time', 'desc')
        ->get()
        ->map(function($event){
            return [
                'title' => $event->title,
                'event_time' => $event->event_time,
                'user_name' => $event->user->name,
                'user_role' => $event->user->role,
            ];
        });
@endphp

    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>reHOPE - Home</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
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
        <a href="{{ route('login') }}" class="nav-link login">Log in <i class="fas fa-user-circle"></i></a>
    </div>
</nav>
<!-- حاوية الإشعارات -->
<div id="notifications-container" class="notifications-container"></div>

<!-- تمرير البيانات من الـ Controller -->
<script>
    window.eventsNotifications = @json($eventsForNotifications ?? []);
</script>

<main class="hero-section">
    <div class="hero-content">
        <h1>We are <span class="highlight">reHOPE</span></h1>
        <div class="hero-text">
            <span class="text-line">A humanitarian digital platform</span>
            <span class="text-line">connecting patients in need</span>
            <span class="text-line">of prosthetic limbs with volunteer</span>
            <span class="text-line">doctors and clinics free of charge.</span>
        </div>
    </div>
    <div class="hero-image">
        <img src="img/img4.jpg" alt="Advanced Prosthetic Technology">
    </div>
</main>

<section class="prosthetics-showcase">
    <div class="prosthetic-card">
        <div class="card-image">
            <img src="img/img5.jpeg" alt="Echelon Prosthetic">
        </div>
        <div class="card-content">
            <h3>Echelon</h3>
            <a href="{{Route('Prosthetics')}}" class="card-link">
                <span>Learn More</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="prosthetic-card">
        <div class="card-image">
            <img src="img/img6.jpeg" alt="Elite Blade Prosthetic">
        </div>
        <div class="card-content">
            <h3>Elite Blade</h3>
            <a href="{{Route('Prosthetics')}}" class="card-link">
                <span>Learn More</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="prosthetic-card">
        <div class="card-image">
            <img src="img/img7.jpg" alt="Manifesto Fingers Prosthetic">
        </div>
        <div class="card-content">
            <h3>Manifesto Fingers</h3>
            <a href="{{Route('Prosthetics')}}" class="card-link">
                <span>Learn More</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="footer-logo">
        <img src="img/img8.jpg" alt="reHOPE" class="footer-logo-img">
    </div>
    <div class="footer-social">
        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i> reHOPE</a>
        <a href="#" class="social-link"><i class="fab fa-google"></i> @reHOPE@gmail.com</a>
        <a href="#" class="social-link"><i class="fab fa-instagram"></i> reHOPE</a>
        <a href="#" class="social-link"><i class="fab fa-whatsapp"></i> +962782337009</a>
    </div>
</footer>

<script src="home.js"></script>
</body>
</html>
