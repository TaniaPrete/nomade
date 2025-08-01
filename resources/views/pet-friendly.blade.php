@extends('layouts.app')

@section('content')

<section class="petfriendly-hero">
    <h1>Pet Friendly</h1>
    <p>Viaggiare con cani e gatti è possibile (e bellissimo). Ecco alcuni consigli utili e un modo per aiutare anche chi non ha una casa.</p>
</section>

<section class="petfriendly-tips">
    <h2>Consigli per viaggiare con amici a 4 zampe 🐾</h2>
    <ul class="tips-list">
        <li>Prepara un kit da viaggio con acqua, ciotole, cibo, sacchetti e documenti.</li>
        <li>Verifica sempre che hotel, trasporti e ristoranti siano pet friendly.</li>
        <li>In treno: cani piccoli gratis nel trasportino, cani grandi con guinzaglio e museruola.</li>
        <li>In aereo: chiedi sempre alla compagnia, ogni volo ha le sue regole!</li>
        <li>Controlla la normativa del paese in cui viaggi (vaccini obbligatori, microchip, ecc.).</li>
        <li>In spiaggia: portati un ombrellone e acqua anche per loro ☀️</li>
        <li>Non dimenticare i momenti di pausa e gioco!</li>
    </ul>
</section>

<section class="petfriendly-donation">
    <h2>Dona una zampa 🐾</h2>
    <p>Se puoi, aiuta un'associazione che si prende cura degli animali in difficoltà.</p>
    <a class="donate-button" href="https://www.lav.it" target="_blank" rel="noopener">Dona su LAV</a>
</section>

@endsection
