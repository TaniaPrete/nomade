@extends('layouts.app')

@section('content')

<section class="contact-page">
    <h1>Contattami</h1>

    @if (session('success'))
        <div class="alert alert-success" style="margin-bottom: 20px; color: green;">
            {{ session('success') }}
        </div>
    @endif

    <p>Hai una domanda, un'idea, una collaborazione da proporre? Scrivimi 🐾</p>

    <form action="{{ route('contatti.invia') }}" method="POST" class="contact-form">
        @csrf

        <div class="form-group">
            <label for="nome">Nome</label>
            <input type="text" name="nome" id="nome" placeholder="Il tuo nome" value="{{ old('nome') }}">
            @error('nome')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" name="email" id="email" placeholder="la-tua@email.it" value="{{ old('email') }}" required>
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="messaggio">Messaggio *</label>
            <textarea name="messaggio" id="messaggio" rows="5" placeholder="Scrivimi qui..." required>{{ old('messaggio') }}</textarea>
            @error('messaggio')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="submit-btn">Invia messaggio</button>
    </form>
</section>

@endsection
