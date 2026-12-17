@extends('layouts.app')

@section('content')
    <h1>Ajouter un auteur</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('authors.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" value="{{ old('nom') }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Nationalité</label>
            <input type="text" name="nationalite" value="{{ old('nationalite') }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Année de naissance</label>
            <input type="number" name="annee_naissance" value="{{ old('annee_naissance') }}" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
@endsection