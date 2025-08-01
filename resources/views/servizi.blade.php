@extends('layouts.app')

@section('content')

<section class="services-section">
    <h2 class="animated-title">Cosa possiamo fare per te 🐾</h2>
    <p class="subtitle">Servizi creativi, coccole pelose e tanta bellezza condivisa nel mondo.</p>

    <div class="services-grid">
        <!-- Servizio 1 -->
        <div class="service-card">
            <i class="fas fa-camera-retro"></i>
            <h3>Shooting Fotografico</h3>
            <p>Realizziamo servizi fotografici in giro per il mondo, catturando emozioni, luoghi e storie uniche.</p>
            <img src="{{ asset('storage/images/paw.png') }}" class="zampa-animata" alt="zampetta">
        </div>

        <!-- Servizio 2 -->
        <div class="service-card">
            <i class="fas fa-globe"></i>
            <h3>Consulenze Web & Comunicazione</h3>
            <p>Ti aiutiamo a costruire la tua presenza online con siti su misura e strategie comunicative autentiche.</p>
            <img src="{{ asset('storage/images/paw.png') }}" class="zampa-animata" alt="zampetta">
        </div>

        <!-- Servizio 3 -->
        <div class="service-card">
            <i class="fas fa-map-marked-alt"></i>
            <h3>Consigli di Viaggio</h3>
            <p>Condividiamo itinerari, dritte pet-friendly e sogni vissuti, per ispirare il tuo prossimo viaggio.</p>
            <img src="{{ asset('storage/images/paw.png') }}" class="zampa-animata" alt="zampetta">
        </div>

        <!-- Servizio 4 -->
        <div class="service-card">
            <i class="fas fa-paint-brush"></i>
            <h3>Quadri Dipinti a Mano</h3>
            <p>Le opere di Giorgia trasformano emozioni in colori: acquistabili online o durante gli eventi.</p>
            <img src="{{ asset('storage/images/paw.png') }}" class="zampa-animata" alt="zampetta">
        </div>

        <!-- Servizio 5 -->
        <div class="service-card">
            <i class="fas fa-heart"></i>
            <h3>Coccole Terapeutiche</h3>
            <p>Balto e Salem regalano fusa e scodinzolii a chi ne ha più bisogno. Terapia emozionale garantita 🐾</p>
            <img src="{{ asset('storage/images/paw.png') }}" class="zampa-animata" alt="zampetta">
        </div>
    </div>
</section>

@endsection
