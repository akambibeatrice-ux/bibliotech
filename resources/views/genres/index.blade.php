@extends('layouts.app')

@section('content')
    <h1>Liste des genres</h1>

    <a href="{{ route('genres.create') }}" class="btn btn-primary mb-3">Ajouter un genre</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <ul class="list-group">
        @forelse ($genres as $genre)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <a href="{{ route('genres.show', $genre) }}">{{ $genre->nom }}</a>
                <span class="badge bg-secondary">{{ $genre->books->count() }} livre(s)</span>
            </li>
        @empty
            <li class="list-group-item">Aucun genre pour le moment.</li>
        @endforelse
    </ul>
@endsection