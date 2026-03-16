{{-- resources/views/accueil.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Gestion des Etudiants</title>
{{-- Bootstrap CSS via CDN --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
 rel="stylesheet">
</head>
    <body class="bg-light">
        {{-- Barre de navigation --}}
        <nav class="navbar navbar-dark bg-primary px-4">

            {{-- Titre de l'application dans la navbar --}}
            <span class="navbar-brand fw-bold">Gestion des Etudiants</span>
            
            {{-- Boutons a droite de la navbar --}}
            <div>
                @guest
                    {{-- Visible seulement si l'utilisateur N'est PAS connecte --}}
                     
                    <a href="{{ route('login') }}"
                    class="btn btn-outline-light btn-sm me-2">Se connecter</a>

                    {{-- lien d'inscription --}}
                    <a href="{{ route('register') }}"
                    class="btn btn-light btn-sm">S'inscrire</a>
                @endguest
                @auth
                    {{-- Visible seulement si l'utilisateur EST connecte --}}
                    <span class="text-white me-3">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button class="btn btn-outline-light btn-sm">Deconnexion</button>
                    </form>
                @endauth
            </div>
        </nav>
        {{-- Hero section (banniere principale)  --}}
        {{-- jumbotron = grande zone de mise en avant --}}
        <div class="bg-primary text-white text-center py-5">
            <div class="container">
                <h1 class="display-4 fw-bold">Plateforme de Gestion des Etudiants</h1>
                <p class="lead mt-3">
                Suivez vos notes, calculez votre moyenne et gerez votre parcours academique.
                </p>
                    {{-- Boutons d'appel a l'action --}}
                @guest
                        <a href="{{ route('register') }}"
                        class="btn btn-light btn-lg mt-3 me-2">Creer un compte</a>
                        <a href="{{ route('login') }}"
                        class="btn btn-outline-light btn-lg mt-3">Se connecter</a>
                    @guest
                    <a href="{{ route('register') }}"
                    class="btn btn-light btn-lg mt-3 me-2">Creer un compte</a>
                    <a href="{{ route('login') }}"
                    class="btn btn-outline-light btn-lg mt-3">Se connecter</a>
                @endguest

                @auth
                    <a href="{{ route('dashboard') }}"
                    class="btn btn-light btn-lg mt-3">Acceder a mon espace</a>
                @endauth
            </div>
        </div>
        {{--  3 cartes de presentation  --}}
        <div class="container my-5">
            {{-- row = ligne de la grille Bootstrap --}}
            {{-- col-md-4 = chaque carte prend 4 colonnes sur 12 (= 3 colonnes cote a cote) --}}
            <div class="row g-4">
                <div class="col-md-4">
                    {{-- card = composant Bootstrap avec bords arrondis et ombre --}}
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <h3 class="card-title text-primary">Mes Notes</h3>
                            <p class="card-text text-muted">
                            Ajoutez et consultez vos notes par matiere en quelques clics.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <h3 class="card-title text-success">Ma Moyenne</h3>
                            <p class="card-text text-muted">
                            Votre moyenne generale est calculee automatiquement en temps reel.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <h3 class="card-title text-danger">Espace Admin</h3>
                            <p class="card-text text-muted">
                            Les administrateurs supervisent les etudiants et gèrent les matieres.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        
        <footer class="bg-dark text-white text-center py-3 mt-5">
        <small>Gestion des Etudiants &copy; 2026</small>
        </footer>
       
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
        </script>
    </body>
</html>
