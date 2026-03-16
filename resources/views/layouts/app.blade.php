<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GesEtud</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary px-4 mb-4">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">GesEtud</a>
        <div class="d-flex align-items-center gap-2">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="btn btn-outline-light btn-sm">Admin</a>
                @else
                    <a href="{{ route('dashboard') }}"
                       class="btn btn-outline-light btn-sm">Mes Notes</a>
                  
                @endif
                <span class="text-white small">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">Deconnexion</button>
                </form>
            @endauth
            @guest
                <a href="{{ route('login') }}"
                   class="btn btn-outline-light btn-sm">Connexion</a>
                <a href="{{ route('register') }}"
                   class="btn btn-light btn-sm">Inscription</a>
            @endguest
        </div>
    </nav>

    <div class="container">
        @if(session('succes'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('succes') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
