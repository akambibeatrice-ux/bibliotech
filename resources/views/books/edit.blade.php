@extends('layouts.app')

@section('content')
    <h1>Modifier le livre</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.update', $book) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Titre</label>
            <input type="text" name="titre" value="{{ old('titre', $book->titre) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>ISBN</label>
            <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Année</label>
            <input type="number" name="annee" value="{{ old('annee', $book->annee) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Résumé</label>
            <textarea name="resume" class="form-control">{{ old('resume', $book->resume) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Nombre de pages</label>
            <input type="number" name="nb_pages" value="{{ old('nb_pages', $book->nb_pages) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>État</label>
            <select name="etat" class="form-control">
                <option value="neuf" {{ $book->etat == 'neuf' ? 'selected' : '' }}>Neuf</option>
                <option value="bon" {{ $book->etat == 'bon' ? 'selected' : '' }}>Bon</option>
                <option value="abime" {{ $book->etat == 'abime' ? 'selected' : '' }}>Abîmé</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Auteur</label>
            <select name="author_id" class="form-control">
                @foreach ($authors as $author)
                    <option value="{{ $author->id }}" {{ $book->author_id == $author->id ? 'selected' : '' }}>{{ $author->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Genres</label><br>
            @foreach ($genres as $genre)
                <div class="form-check form-check-inline">
                    <input type="checkbox" name="genres[]" value="{{ $genre->id }}" class="form-check-input"
                        {{ $book->genres->contains($genre->id) ? 'checked' : '' }}>
                    <label class="form-check-label">{{ $genre->nom }}</label>
                </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
    </form>
@endsection