@extends('layouts.app')

@section('content')
    <h1>Liste des livres</h1>

    <a href="{{ route('books.create') }}" class="btn btn-primary mb-3">Ajouter un livre</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Auteur</th>
                <th>Année</th>
                <th>État</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td>{{ $book->titre }}</td>
                    <td>{{ $book->author->nom }}</td>
                    <td>{{ $book->annee }}</td>
                    <td>{{ $book->etat }}</td>
                    <td>
                        <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-info">Voir</a>
                        <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Modifier</a>
                        <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce livre ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Aucun livre pour le moment.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection