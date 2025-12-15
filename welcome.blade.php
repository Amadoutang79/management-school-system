<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>School Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container text-center mt-5">
    <h1 class="mb-4">🎓 School Management System</h1>

    <p class="lead">
        Plateforme de gestion scolaire : élèves, enseignants, classes et notes.
    </p>

    <div class="mt-4">
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">
                Accéder au tableau de bord
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-success btn-lg me-2">
                Connexion
            </a>

            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">
                    Inscription
                </a>
            @endif
        @endauth
    </div>
</div>

</body>
</html>
