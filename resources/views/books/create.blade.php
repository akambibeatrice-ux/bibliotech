@extends('layouts.app')

@section('content')
    <h1>Ajouter un livre</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Titre</label>
            <input type="text" name="titre" value="{{ old('titre') }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>ISBN</label>
            <input type="text" name="isbn" value="{{ old('isbn') }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Année</label>
            <input type="number" name="annee" value="{{ old('annee') }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Résumé</label>
            <textarea name="resume" class="form-control">{{ old('resume') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Nombre de pages</label>
            <input type="number" name="nb_pages" value="{{ old('nb_pages') }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>État</label>
            <select name="etat" class="form-control">
                <option value="neuf">Neuf</option>
                <option value="bon">Bon</option>
                <option value="abime">Abîmé</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Auteur</label>
            <select name="author_id" class="form-control">
                @foreach ($authors as $author)
                    <option value="{{ $author->id }}">{{ $author->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Genres</label><br>
            @foreach ($genres as $genre)
                <div class="form-check form-check-inline">
                    <input type="checkbox" name="genres[]" value="{{ $genre->id }}" class="form-check-input">
                    <label class="form-check-label">{{ $genre->nom }}</label>
                </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
@endsection