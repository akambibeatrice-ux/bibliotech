@extends('layouts.app')

@section('content')
    <h1>Genre : {{ $genre->nom }}</h1>

    <a href="{{ route('genres.index') }}" class="btn btn-secondary mb-3">Retour à la liste</a>

    <h3>Livres de ce genre</h3>
    <ul class="list-group">
        @forelse ($books as $book)
            <li class="list-group-item">
                <a href="{{ route('books.show', $book) }}">{{ $book->titre }}</a> — {{ $book->author->nom }}
            </li>
        @empty
            <li class="list-group-item">Aucun livre dans ce genre.</li>
        @endforelse
    </ul>
@endsection