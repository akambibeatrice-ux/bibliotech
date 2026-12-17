<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::all();
        return view('authors.index', ['authors' => $authors]);
    }

    public function create()
    {
        return view('authors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|min:2|max:255',
            'nationalite' => 'required|string|max:255',
            'annee_naissance' => 'required|integer',
        ]);

        Author::create($request->all());

        return redirect()->route('authors.index')->with('success', 'Auteur ajouté avec succès.');
    }

    public function show(Author $author)
    {
        $books = $author->books;
        return view('authors.show', ['author' => $author, 'books' => $books]);
    }
}
  

