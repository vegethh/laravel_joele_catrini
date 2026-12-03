<x-layout title="Homepage">
    <div class="text-center">
        <h1 class="mb-4">Benvenuto nel mio Blog</h1>
        <p class="lead mb-4">Qui puoi creare e leggere articoli.</p>

        <a href="{{ route('articles.create') }}" class="btn btn-primary btn-lg me-2">
            Crea un articolo
        </a>

        <a href="{{ route('articles.index') }}" class="btn btn-outline-primary btn-lg">
            Vedi tutti gli articoli
        </a>
    </div>
</x-layout>