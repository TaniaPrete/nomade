<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nomade a Quattro Zampe</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite('resources/css/app.css')
    <!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />


       
            
</head>
<body>
    <header>
        <nav>
    <a href="/">
        <i class="fas fa-home"></i> Home
    </a>
    <a href="/chi-siamo">
        <i class="fas fa-users"></i> Chi Siamo
    </a>
    <a href="/servizi">
        <i class="fas fa-hand-sparkles"></i> Servizi
    </a>
    <a href="/portfolio">
        <i class="fas fa-images"></i> Portfolio
    </a>
    <a href="/pet-friendly">
        <i class="fas fa-paw paw-dog"></i></i> Pet Friendly
    </a>
    <a href="{{ url('/nocancer') }}" class="highlighted-link">
        <i class="fas fa-ribbon"></i> #NoCancer
    </a>
    <a href="/contatti">
        <i class="fas fa-envelope"></i> Contatti
    </a>
</nav>


        <!-- Selettore lingua con bandierine -->
        <div class="language-switcher">
            <a href="{{ url('language/it') }}">
                <img src="{{ asset('storage/images/flags/it.png') }}" alt="IT" width="20" height="15"> IT
            </a>
            <a href="{{ url('language/en') }}">
                <img src="{{ asset('storage/images/flags/en.png') }}" alt="EN" width="20" height="15"> EN
            </a>
            <a href="{{ url('language/es') }}">
                <img src="{{ asset('storage/images/flags/es.png') }}" alt="ES" width="20" height="15"> ES
            </a>
        </div>
    </header>

    @yield('content')
   <audio id="background-music" autoplay loop>
    <source src="{{ asset('storage/music/soft-piano.mp3') }}" type="audio/mpeg">
    Il tuo browser non supporta l'audio HTML5.
</audio>

    @include('components.footer')
    <!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        new Swiper('.swiper', {
            loop: true,
            autoplay: {
                delay: 3000,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    });
</script>

</body>
</html>
