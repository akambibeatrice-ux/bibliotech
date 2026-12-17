<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::all();
        return view('genres.index', ['genres' => $genres]);
    }

    public function create()
    {
        return view('genres.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|min:2|max:255',
        ]);

        Genre::create($request->all());

        return redirect()->route('genres.index')->with('success', 'Genre ajouté avec succès.');
    }

    public function show(Genre $genre)
    {
        $books = $genre->books;
        return view('genres.show', ['genre' => $genre, 'books' => $books]);
    }
}