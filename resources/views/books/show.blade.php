@extends('layouts.app')

@section('content')
    <h1>{{ $book->titre }}</h1>
    <p><strong>Auteur :</strong> <a href="{{ route('authors.show', $book->author) }}">{{ $book->author->nom }}</a></p>
    <p><strong>ISBN :</strong> {{ $book->isbn }}</p>
    <p><strong>Année :</strong> {{ $book->annee }}</p>
    <p><strong>Nombre de pages :</strong> {{ $book->nb_pages }}</p>
    <p><strong>État :</strong> {{ $book->etat }}</p>
    <p><strong>Résumé :</strong> {{ $book->resume }}</p>

    <p><strong>Genres :</strong>
        @forelse ($book->genres as $genre)
            <span class="badge bg-secondary">{{ $genre->nom }}</span>
        @empty
            Aucun genre associé.
        @endforelse
    </p>

    <a href="{{ route('books.edit', $book) }}" class="btn btn-warning">Modifier</a>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Retour à la liste</a>

    <hr>

    <h3>Historique des emprunts</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Emprunteur</th>
                <th>Date d'emprunt</th>
                <th>Date de retour</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td>{{ $loan->nom_emprunteur }}</td>
                    <td>{{ $loan->date_emprunt }}</td>
                    <td>
                        @if ($loan->date_retour)
                            {{ $loan->date_retour }}
                        @else
                            <form action="{{ route('loans.update', $loan) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="date_retour" value="{{ now()->toDateString() }}">
                                <button type="submit" class="btn btn-sm btn-success">Retourner</button>
                            </form>
                        @endif

                    </td>
                </tr>
            @empty
                <tr><td colspan="3">Aucun emprunt pour ce livre.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h4>Enregistrer un nouvel emprunt</h4>
    <form action="{{ route('loans.store') }}" method="POST">
        @csrf
        <input type="hidden" name="book_id" value="{{ $book->id }}">
        <div class="mb-3">
            <label>Nom de l'emprunteur</label>
            <input type="text" name="nom_emprunteur" class="form-control">
        </div>
        <div class="mb-3">
            <label>Date d'emprunt</label>
            <input type="date" name="date_emprunt" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Emprunter</button>
    </form>
@endsection