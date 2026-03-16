<x-guest-layout>
<div class="text-center mb-4">
<h2 class="fw-bold text-primary">Inscription</h2>
<p class="text-muted">Creez votre compte etudiant</p>
</div>
<form method="POST" action="{{ route('register') }}">
@csrf
{{-- Nom --}}
<div class="mb-3">
<x-input-label for="name" :value="__('Nom complet')" class="form-label" />
<x-text-input id="name" name="name" type="text"
 :value="old('name')" required autofocus
 class="form-control" />
<x-input-error :messages="$errors->get('name')" class="text-danger small" />
</div>
{{-- Email --}}
<div class="mb-3">
<x-input-label for="email" :value="__('Adresse email')" class="form-label" />
<x-text-input id="email" name="email" type="email"
 :value="old('email')" required class="form-control" />
<x-input-error :messages="$errors->get('email')" class="text-danger small" />
</div>
{{-- Mot de passe --}}
<div class="mb-3">
<x-input-label for="password" :value="__('Mot de passe')" class="form-label" />
<x-text-input id="password" name="password" type="password"
 required class="form-control" />
<x-input-error :messages="$errors->get('password')" class="text-danger small" />
</div>
{{-- Confirmation --}}
<div class="mb-3">
<x-input-label for="password_confirmation"
 :value="__('Confirmer le mot de passe')" class="form-label" />
<x-text-input id="password_confirmation" name="password_confirmation"
 type="password" required class="form-control" />
</div>
{{-- Information role — PAS un champ modifiable --}}
{{-- Le role est force a 'etudiant' dans le controller --}}
<div class="alert alert-info py-2 small mb-3">
Votre compte sera cree avec le role <strong>Etudiant</strong>.
</div>
<div class="d-grid mb-3">
<x-primary-button class="btn btn-primary w-100">
Creer mon compte
</x-primary-button>
</div>
<div class="text-center">
<a href="{{ route('login') }}" class="text-decoration-none">
Deja inscrit ? Se connecter
</a>
</div>
</form>
</x-guest-layout>
