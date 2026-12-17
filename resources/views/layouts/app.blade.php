<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BiblioTech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
        <a class="navbar-brand" href="{{ route('books.index') }}">BiblioTech</a>
        <div class="navbar-nav">
            <a class="nav-link text-light" href="{{ route('books.index') }}">Livres</a>
            <a class="nav-link text-light" href="/authors">Auteurs</a>
            <a class="nav-link text-light" href="/genres">Genres</a>
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>
</body>
</html>