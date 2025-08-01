@extends('layouts.app')

@section('content')

<section class="about-section">
    <h2>Chi Siamo</h2>
    <p>
        Mi chiamo <strong>Tania</strong>, sono una web developer, fotografa e viaggiatrice. Questo progetto racconta la nostra storia: 
        la mia, quella di <strong>Giorgia</strong>, artista e anima creativa, e dei nostri compagni a quattro zampe: <strong>Balto</strong>, il nostro cane esploratore, e <strong>Salem</strong>, il nostro gatto curioso.
    </p>

    <p>
        Insieme percorriamo il mondo con zaino in spalla e sogni nel cuore, creando esperienze, progetti e connessioni ovunque andiamo.
    <!-- Carosello -->
    <div class="carousel">
        <div class="carousel-track">
            <img src="{{ asset('storage/images/carousel/5.jpeg') }}" alt="Foto 5">
            <img src="{{ asset('storage/images/carousel/4.jpeg') }}" alt="Foto 4">
            <img src="{{ asset('storage/images/carousel/2.jpeg') }}" alt="Foto 2">
            <img src="{{ asset('storage/images/carousel/6.jpeg') }}" alt="Foto 6">
            <img src="{{ asset('storage/images/carousel/7.jpeg') }}" alt="Foto 7">
            <img src="{{ asset('storage/images/carousel/9.jpeg') }}" alt="Foto 9">
            <img src="{{ asset('storage/images/carousel/10.jpeg') }}" alt="Foto 10">
        </div>
    </div>
</section>

@endsection
