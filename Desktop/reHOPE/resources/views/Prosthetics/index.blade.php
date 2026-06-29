<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>reHOPE - Prosthetic Parts Gallery</title>
    @vite(['resources/css/Prosthetics.css', 'resources/js/Prosthetics.js'])

</head>
<body>
<nav class="navbar">
    <div class="logo">
        <img src="img/img8.jpg" alt="reHOPE" class="logo-img">
        <span>REHOPE</span>
    </div>
    <div class="nav-links">
        <a href="{{ Route('welcome') }}" class="nav-link active">Home</a>
        <a href="{{Route('Prosthetics')}}" class="nav-link">Prosthetics</a>
        <a href="{{ Route('stories') }}" class="nav-link">Stories</a>
        <a href="mailto:rehope.20gmail.com" class="nav-link">Support</a>
        <a href="{{ route('login') }}" class="nav-link login">Log in <i class="fas fa-user-circle"></i></a>

    </div>
</nav>

<main class="gallery-wrapper">
    <header class="gallery-header">
        <h1>Prosthetic Parts Gallery</h1>
        <p>Here we display photos of various prosthetic components along with brief info about each one</p>
    </header>

    <div class="filter-section">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Search">
        </div>
        <div class="type-filter">
            <select id="typeFilter">
                <option value="">Type</option>
                <option value="hand">Hand</option>
                <option value="finger">Finger</option>
                <option value="leg">Leg</option>
                <option value="foot">Foot</option>
            </select>
            <i class="fas fa-chevron-down"></i>
        </div>
    </div>

    <section class="gallery-grid" id="galleryGrid">
        <!-- Prosthetic Part 1 -->
        @foreach($prostheticParts as $part)
            <article class="prosthetic-card" data-type="{{ $part->type }}">
                <div class="prosthetic-content">
                    <h2 class="prosthetic-name">{{ $part->name }}</h2>
                    <p class="prosthetic-description">{{ $part->description }}</p>
                    <h3 class="specs-heading">Specifications:</h3>
                    <ul class="specs-list">
                        @foreach(explode("\n", $part->specs) as $spec)
                            <li>{{ $spec }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="prosthetic-image">
                    <img src="{{ asset('storage/' . $part->image) }}" alt="{{ $part->name }}">
                </div>
            </article>
        @endforeach
{{--        <!-- Prosthetic Part 2 -->--}}
{{--        <article class="prosthetic-card" data-type="leg">--}}
{{--            <div class="prosthetic-content">--}}
{{--                <h2 class="prosthetic-name">Elite Blade</h2>--}}
{{--                <p class="prosthetic-description">The socket is made of lightweight carbon fiber, the knee is microprocessor-controlled for smoother movement, and the energy-storing foot improves balance and walking efficiency</p>--}}
{{--                <h3 class="specs-heading">Specifications:</h3>--}}
{{--                <ul class="specs-list">--}}
{{--                    <li>Material: Carbon fiber socket</li>--}}
{{--                    <li>Control: Microprocessor-controlled knee</li>--}}
{{--                    <li>Features: Energy-storing foot</li>--}}
{{--                </ul>--}}
{{--            </div>--}}
{{--            <div class="prosthetic-image">--}}
{{--                <img src="img/img6.jpeg" alt="Elite Blade">--}}
{{--            </div>--}}
{{--        </article>--}}

{{--        <!-- Prosthetic Part 3 -->--}}
{{--        <article class="prosthetic-card" data-type="foot">--}}
{{--            <div class="prosthetic-content">--}}
{{--                <h2 class="prosthetic-name">Echelon</h2>--}}
{{--                <p class="prosthetic-description">The award-winning Echelon is a waterproof prosthetic foot with a hydraulic ankle that absorbs and damps on impact, self-aligning on rough and sloping surfaces and remaining dorsiflexed at toe-off.</p>--}}
{{--                <h3 class="specs-heading">Specifications:</h3>--}}
{{--                <ul class="specs-list">--}}
{{--                    <li>These design features reduce abnormal pressure, improve comfort and balance, thereby lowering the risk of falls and preserving musculoskeletal health.</li>--}}
{{--                </ul>--}}
{{--            </div>--}}
{{--            <div class="prosthetic-image">--}}
{{--                <img src="img/13.png" alt="Echelon">--}}
{{--            </div>--}}
{{--        </article>--}}

{{--        <!-- Prosthetic Part 4 -->--}}
{{--        <article class="prosthetic-card" data-type="leg">--}}
{{--            <div class="prosthetic-content">--}}
{{--                <h2 class="prosthetic-name">Linx</h2>--}}
{{--                <p class="prosthetic-description">Fully integrated, microprocessor controlled lower limb system for above knee amputees.</p>--}}
{{--                <h3 class="specs-heading">Specifications:</h3>--}}
{{--                <ul class="specs-list">--}}
{{--                    <li>Intuitive Programming Software via PC or App</li>--}}
{{--                    <li>Up to 3 days battery life</li>--}}
{{--                    <li>Sandal Toe Foot Shell</li>--}}
{{--                </ul>--}}
{{--            </div>--}}
{{--            <div class="prosthetic-image">--}}
{{--                <img src="img/12.png" alt="Linx">--}}
{{--            </div>--}}
{{--        </article>--}}

{{--        <!-- Prosthetic Part 5 -->--}}
{{--        <article class="prosthetic-card" data-type="finger">--}}
{{--            <div class="prosthetic-content">--}}
{{--                <h2 class="prosthetic-name">CYBI FINGERS</h2>--}}
{{--                <p class="prosthetic-description">A prosthetic limb resembling a device with additional accessories and a custom design. It is very lightweight, battery-free, electronics-free, and waterproof.</p>--}}
{{--                <h3 class="specs-heading">Specifications:</h3>--}}
{{--                <ul class="specs-list">--}}
{{--                    <li>Weight: 250g</li>--}}
{{--                    <li>Maximum load: Up to 1.5kg</li>--}}
{{--                    <li>Age: 2 to 99 years</li>--}}
{{--                </ul>--}}
{{--            </div>--}}
{{--            <div class="prosthetic-image">--}}
{{--                <img src="img/15.jpeg" alt="CYBI FINGERS">--}}
{{--            </div>--}}
{{--        </article>--}}

{{--        <!-- Prosthetic Part 6 -->--}}
{{--        <article class="prosthetic-card" data-type="hand">--}}
{{--            <div class="prosthetic-content">--}}
{{--                <h2 class="prosthetic-name">INDY HAND</h2>--}}
{{--                <p class="prosthetic-description">A robotic forearm prosthesis with a single gripper. Control of the prosthesis is facilitated by electromyography (EMG) sensors.</p>--}}
{{--                <h3 class="specs-heading">Specifications:</h3>--}}
{{--                <ul class="specs-list">--}}
{{--                    <li>Maximum load: Up to 20 kg</li>--}}
{{--                    <li>Weight: 500 g</li>--}}
{{--                    <li>Control: Electromyography (EMG) sensors</li>--}}
{{--                    <li>Age range: 8 to 99 years</li>--}}
{{--                </ul>--}}
{{--            </div>--}}
{{--            <div class="prosthetic-image">--}}
{{--                <img src="img/14.jpeg" alt="INDY HAND">--}}
{{--            </div>--}}
{{--        </article>--}}

{{--        <!-- Prosthetic Part 7 -->--}}
{{--        <article class="prosthetic-card" data-type="hand">--}}
{{--            <div class="prosthetic-content">--}}
{{--                <h2 class="prosthetic-name">CYBI HAND</h2>--}}
{{--                <p class="prosthetic-description">The prosthetic limb is powered via cables and does most of its work on its own, without any electronics.</p>--}}
{{--                <h3 class="specs-heading">Specifications:</h3>--}}
{{--                <ul class="specs-list">--}}
{{--                    <li>Age: 2 to 99 years.</li>--}}
{{--                    <li>Weight: 500 g.</li>--}}
{{--                    <li>Maximum load: Up to 2 kg.</li>--}}
{{--                </ul>--}}
{{--            </div>--}}
{{--            <div class="prosthetic-image">--}}
{{--                <img src="img/16.jpeg" alt="CYBI HAND">--}}
{{--            </div>--}}
{{--        </article>--}}
    </section>
</main>

<script src="prosthetic.js"></script>
</body>
</html>
