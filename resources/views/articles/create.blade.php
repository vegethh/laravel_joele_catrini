<x-layout title="Crea Articolo">
    <h1 class="mb-4">Crea un nuovo articolo</h1>

    <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Titolo</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title">
            @error('title')
            <p class="text-danger">{{ $message }}<p>
                @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Descrizione</label>
            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="5" id="description"></textarea>
            @error('description')
            <p class="text-danger">{{ $message }}<p>
                @enderror
        </div>

        <div class="mb-3">
            <label for="img" class="form-label">Immagine Post</label>
            <input type="file" class="form-control" name="img" id="img">
        </div>

        <button type="submit" class="btn btn-primary">Salva Articolo</button>
    </form>
</x-layout>