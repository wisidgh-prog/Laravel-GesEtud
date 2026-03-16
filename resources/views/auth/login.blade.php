<x-guest-layout>
{{-- Titre personnalise --}}
<div class="text-center mb-4">
    <h2 class="fw-bold text-primary">Connexion</h2>
    <p class="text-muted">Gestion des Etudiants</p>
</div>
<x-auth-session-status class="mb-3" :status="session('status')" />
<form method="POST" action="{{ route('login') }}">
    @csrf
    {{-- Email --}}
    <div class="mb-3">
    <x-input-label for="email" :value="__('Adresse email')" class="form-label" />
    <x-text-input id="email" name="email" type="email"
    :value="old('email')" required autofocus
    class="form-control" />
    <x-input-error :messages="$errors->get('email')" class="text-danger small" />
    </div>
    {{-- Mot de passe --}}
    <div class="mb-3">
    <x-input-label for="password" :value="__('Mot de passe')" class="form-label" />
    <x-text-input id="password" name="password" type="password"
    required class="form-control" />
    <x-input-error :messages="$errors->get('password')" class="text-danger small" />
    </div>
    {{-- Bouton connexion --}}
    <div class="d-grid mb-3">
    {{-- d-grid + w-100 = bouton pleine largeur --}}
    <x-primary-button class="btn btn-primary w-100">
    Se connecter
    </x-primary-button>
    </div>
    {{-- Liens --}}
    <div class="text-center">
    <a href="{{ route('register') }}" class="text-decoration-none">
    Pas encore inscrit ? Creer un compte
    </a>
    <br>
    <a href="{{ route('home') }}" class="text-muted small">
    Retour a l'accueil
    </a>
    </div>
</form>
</x-guest-layout>
