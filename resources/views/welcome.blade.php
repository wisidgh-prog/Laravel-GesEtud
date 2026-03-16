{{-- C'est la premiere page que voit l'utilisateur sur localhost:8000 --}}
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion des Etudiants</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
    <body>
            <h1>Plateforme de Gestion des Etudiants</h1>
            <p>Bienvenue. Connectez-vous pour acceder a votre espace.</p>
            {{-- @guest : s'affiche seulement si l'utilisateur N'est PAS connecte --}}
            @guest
                <a href="{{ route('login') }}">Se connecter</a>
                <a href="{{ route('register') }}">S'inscrire</a>
            @endguest
            {{-- @auth : s'affiche seulement si l'utilisateur EST connecte --}}
            @auth
            {{-- isAdmin() est une methode qu'on definira dans le modele User plus tard --}}
            {{-- Pour l'instant vous pouvez mettre juste le lien dashboard --}}
            <p>Connecte en tant que : {{ auth()->user()->name }}</p>
            <a href="{{ route('dashboard') }}">Mon espace</a>
            <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Se deconnecter</button>
            </form>
            @endauth
    </body>
</html>
