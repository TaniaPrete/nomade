@extends('layouts.app')

@section('content')

<!-- Musica soft -->
<audio id="background-music" autoplay loop>
    <source src="{{ asset('storage/music/soft-piano.mp3') }}" type="audio/mpeg">
    Il tuo browser non supporta l'audio.
</audio>

<!-- HERO section -->
<section class="hero">
    <h1>Nomade a Quattro Zampe</h1>
    <p>Un viaggio, due cuori, quattro zampe e mille sogni.</p>
    <a href="#about" class="scroll-btn">Scopri di più</a>
</section>

<!-- About section -->
<section id="about" class="about-section">
    <h2>Chi siamo</h2>
    <p>Siamo una coppia creativa in cammino per il mondo con un cane e un gatto. Offriamo servizi web, arte e fotografia... e un pizzico di magia!</p>
    <img src="{{ asset('storage/images/paw.gif') }}" alt="Zampette che camminano" class="paw-animation">
</section>

<!-- Zainetto cliccabile -->
<a href="{{ url('/chi-siamo') }}" class="backpack-link" title="Scopri il nostro viaggio!">
    <img src="{{ asset('storage/images/icons/immagineprincipale.png') }}" alt="Zaino del viaggio" class="backpack-icon">
</a>

@endsection
