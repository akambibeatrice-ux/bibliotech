@extends('layouts.app')

@section('content')
    <h1>Liste des auteurs</h1>

    <a href="{{ route('authors.create') }}" class="btn btn-primary mb-3">Ajouter un auteur</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Nationalité</th>
                <th>Année de naissance</th>
                <th>Nombre de livres</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($authors as $author)
                <tr>
                    <td>{{ $author->nom }}</td>
                    <td>{{ $author->nationalite }}</td>
                    <td>{{ $author->annee_naissance }}</td>
                    <td>{{ $author->books->count() }}</td>
                    <td>
                        <a href="{{ route('authors.show', $author) }}" class="btn btn-sm btn-info">Voir</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Aucun auteur pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection