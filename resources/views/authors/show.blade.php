@extends('layouts.app')

@section('content')
    <h1>{{ $author->nom }}</h1>
    <p><strong>Nationalité :</strong> {{ $author->nationalite }}</p>
    <p><strong>Année de naissance :</strong> {{ $author->annee_naissance }}</p>

    <a href="{{ route('authors.index') }}" class="btn btn-secondary mb-3">Retour à la liste</a>

    <h3>Livres de cet auteur</h3>
    <ul class="list-group">
        @forelse ($books as $book)
            <li class="list-group-item">
                <a href="{{ route('books.show', $book) }}">{{ $book->titre }}</a> ({{ $book->annee }})
            </li>
        @empty
            <li class="list-group-item">Aucun livre pour cet auteur.</li>
        @endforelse
    </ul>
@endsection