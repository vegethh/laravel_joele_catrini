<x-layout title="Lista Articoli">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Lista Articoli</h1>
        <a href="{{ route('articles.create') }}" class="btn btn-success">Crea nuovo articolo</a>
    </div>

    @forelse ($articles as $article)
        <div class="card mb-3">
            <div class="card-body">
                <img class="card-img" src="{{Storage::url($article->img)}}" alt="Article Image">
                <h5 class="card-title">{{ $article->title }}</h5>
                <p class="card-text">{{ $article->description }}</p>
            </div>
        </div>
    @empty
        <p>Nessun articolo presente.</p>
    @endforelse
</x-layout>