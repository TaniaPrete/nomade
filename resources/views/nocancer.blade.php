@extends('layouts.app')

@section('content')

<!-- Hero -->
<section class="cancer-hero">
    <h1>Contro il Cancro</h1>
    <p class="subtitle">Per mia madre, mia zia, e per chi non smette di lottare ogni giorno.</p>
</section>

<!-- Galleria -->
<section class="cancer-gallery">
    <h2>Ricordi che brillano</h2>
    <div class="gallery-grid">
        <img src="{{ asset('storage/images/cancer/13.JPG') }}" alt="Foto 13">
        <img src="{{ asset('storage/images/cancer/14.jpg') }}" alt="Foto 14">
        <img src="{{ asset('storage/images/cancer/15.jpg') }}" alt="Foto 15">
        <img src="{{ asset('storage/images/cancer/17.jpg') }}" alt="Foto 17">
        <img src="{{ asset('storage/images/cancer/18.jpeg') }}" alt="Foto 18">
        <img src="{{ asset('storage/images/cancer/21.JPG') }}" alt="Foto 21">
        <img src="{{ asset('storage/images/cancer/22.jpg') }}" alt="Foto 22">
        <img src="{{ asset('storage/images/cancer/23.jpg') }}" alt="Foto 23">
        <img src="{{ asset('storage/images/cancer/24.jpg') }}" alt="Foto 24">
    </div>
</section>

<!-- Prevenzione -->
<section class="cancer-prevention">
    <h2>Prevenzione Gratuita</h2>
    <p>Non è mai troppo presto per prendersi cura di sé 💗</p>
    <ul>
        <li>👩‍⚕️ Pap Test e HPV Test</li>
        <li>🎀 Mammografia gratuita ogni 2 anni dai 50 anni</li>
        <li>🧪 Esame del sangue occulto nelle feci</li>
    </ul>
    <p>Scopri di più su:
        <a href="https://www.lilt.it/" target="_blank">LILT</a>,
        <a href="https://www.airc.it/" target="_blank">AIRC</a>,
        <a href="https://www.salute.gov.it/" target="_blank">Ministero Salute</a>
    </p>
</section>

<!-- Donazioni -->
<section class="cancer-support">
    <h2>Aiutaci a fare la differenza</h2>
    <p>Una donazione, una condivisione, un gesto d'amore 💕</p>
    <div class="donation-buttons">
        <a href="https://www.airc.it/sostienici/dona-ora" class="donate-btn" target="_blank">Dona a AIRC</a>
        <a href="https://www.lilt.it/dona-ora" class="donate-btn" target="_blank">Dona a LILT</a>
    </div>
</section>

<!-- Testimonianze -->
<section class="cancer-testimonials">
    <h2>Le Testimonianze</h2>
    <p class="testimonial-intro">
        Se vuoi raccontare la tua storia, se vuoi dare coraggio a tutte quelle donne che ogni giorno lottano contro il cancro, puoi farlo qui.
        <br><br>
        Questa non è solo la voce delle mie donne del cuore, ma di tutte le donne, uomini, bambini che ogni giorno combattono contro questa malattia.
        <br><br>
        💬 Il supporto psicologico è la base per combattere questa malattia. La condivisione è un abbraccio che attraversa lo schermo.
    </p>

    <!-- Form -->
    <div class="testimonial-form">
        <form action="{{ route('testimonianza.invia') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nome">Nome (facoltativo)</label>
                <input type="text" name="nome" id="nome" placeholder="Il tuo nome...">
            </div>

            <div class="form-group">
                <label for="messaggio">La tua storia</label>
                <textarea name="messaggio" id="messaggio" rows="6" placeholder="Scrivi la tua testimonianza..." required></textarea>
            </div>

            <div class="form-group checkbox">
                <input type="checkbox" id="autorizzazione" name="autorizzazione" required>
                <label for="autorizzazione">Autorizzo la pubblicazione della mia testimonianza sul sito</label>
            </div>

            <button type="submit" class="submit-btn">Invia la tua storia</button>
        </form>
    </div>

    <!-- Testimonianze pubblicate -->
    <div class="published-testimonials" style="margin-top: 40px; padding-top: 20px; border-top: 1px dashed #cc6699;">
        <h3>🌷 Storie condivise</h3>

        <div class="testimonial-item" style="margin-bottom: 20px; background-color: #fff0f5; padding: 15px; border-radius: 8px;">
            <p><strong>Anna:</strong> «Il mio sole tramontava ogni sera, ma ogni mattina trovava il coraggio di risorgere. Non c’è buio che possa spegnere una luce che ha deciso di brillare». 💖</p>
        </div>

        {{-- Puoi aggiungere altre testimonianze in futuro copiando la struttura sopra --}}
    </div>
</section>

<!-- Chiusura -->
<section class="cancer-closing">
    <p>💖 Finché continueremo a parlarne, a lottare e a prenderci cura l’uno dell’altro, nessuno sarà davvero solo.</p>
</section>

@endsection
