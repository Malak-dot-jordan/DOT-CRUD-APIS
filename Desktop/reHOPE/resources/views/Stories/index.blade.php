<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>reHOPE - Success Stories</title>
    @vite(['resources/css/Stories.css', 'resources/js/Stories.js'])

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

<main class="stories-wrapper">
    <header class="stories-header">
        <h1>Success Stories</h1>
        <p>Here we showcase real journeys that bring light and strength to others.</p>
    </header>

    <section class="stories-list" id="storiesList">
        <!-- Story 1 -->
        <article class="story-card">
            <div class="story-text">
                <h2 class="story-title">Beauden</h2>
                <p class="story-body">
                    At just seven years old, Beauden is already proving that the proper support can literally help you stand your ground.
                    After losing his legs as a toddler, Beauden is now thriving in school, enjoying life with his friends, and living for
                    his time on the baseball field.
                </p>
            </div>
            <div class="story9-image">
                <img src="img/img9.jpeg" alt="Beauden with prosthetic legs">
            </div>
        </article>

        <!-- Story 2 -->
        <article class="story-card ">
            <div class="story-text">
                <h2 class="story-title">Kian &amp; Callum’s</h2>
                <p class="story-body">
                    This Christmas, Kian and Callum Jarram received the best Christmas present they could have dreamed of, when they
                    received new silicone prosthetic feet. The boys have never let their condition stand in the way of their love of
                    football, although they both suffered from callousing, sores and bruising of their feet as they did not have suitable
                    prosthetic feet to wear.
                </p>
            </div>
            <div class="story10-image">
                <img src="img/img10.jpeg" alt="Kian and Callum playing football">
            </div>
        </article>

        <!-- Story 3 -->
        <article class="story-card">
            <div class="story-text">
                <h2 class="story-title">Grace</h2>
                <p class="story-body">
                    Grace Matthews was 4 when she was rushed to hospital with a temperature, sickness and rash that started on her
                    thigh and chest. To save her life, doctors amputated both of Grace’s legs below the knee, her fingers, half the thumb
                    on her left hand and half her right palm.
                </p>
                <p class="story-body">
                    Mark Ledger, Principle Prosthetist who fitted Grace’s new prostheses said: “It’s been an absolute pleasure to fit
                    these fantastic blades to Grace. The blades are designed for everyday use, not just running, so will help Grace achieve
                    a higher level of activity all the time. She is an inspiration to everyone who meets her and deserves the very best
                    prosthetics available to help her to live like any other 7-year-old girl.”
                </p>
            </div>
            <div class="story11-image">
                <img src="img/img11.jpeg" alt="Grace running with blades">
            </div>
        </article>
    </section>
</main>

<script src="Stories.js"></script>
</body>
</html>

