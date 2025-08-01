<div class="language-switcher">
    @php 
        // Carica la lingua corrente e l'elenco delle lingue disponibili
        $currentLocale = app()->getLocale();
        $locales = ['it', 'en', 'es'];
    @endphp

    @foreach ($locales as $locale)
        @if ($locale === $currentLocale)
            <!-- Lingua attiva: bandierina + codice senza link -->
            <img src="{{ asset('images/flags/' . $locale . '.png') }}" alt="{{ $locale }} flag" width="20" height="15">
            <strong>{{ strtoupper($locale) }}</strong>
        @else
            <!-- Lingua non attiva: link cliccabile -->
            @if (Route::has('language.switch'))
                <!-- Approccio sessione: link alla rotta di cambio lingua -->
                <a href="{{ route('language.switch', ['locale' => $locale]) }}">
                    <img src="{{ asset('images/flags/' . $locale . '.png') }}" alt="{{ $locale }} flag" width="20" height="15">
                    {{ strtoupper($locale) }}
                </a>
            @else
                <!-- Approccio rotte localizzate: link al prefisso locale -->
                <a href="/{{ $locale }}{{ request()->segment(2) ? '/' . request()->segment(2) : '' }}">
                    <img src="{{ asset('images/flags/' . $locale . '.png') }}" alt="{{ $locale }} flag" width="20" height="15">
                    {{ strtoupper($locale) }}
                </a>
            @endif
        @endif
        &nbsp;
    @endforeach
</div>
