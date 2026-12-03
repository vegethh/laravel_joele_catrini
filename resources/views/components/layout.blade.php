<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Il mio Blog' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('homepage') }}">Il mio Blog</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('homepage') }}">Home</a>
                <a class="nav-link" href="{{ route('articles.index') }}">Articoli</a>
                <a class="nav-link" href="{{ route('articles.create') }}">Crea Articolo</a>
            </div>
        </div>
    </nav>

    <main class="container mt-5">
        {{ $slot }}
    </main>

</body>
</html>