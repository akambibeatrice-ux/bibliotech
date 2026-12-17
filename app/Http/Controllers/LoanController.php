<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'nom_emprunteur' => 'required|string|min:2|max:255',
            'date_emprunt' => 'required|date',
        ]);

        Loan::create($request->all());

        return redirect()->route('books.show', $request->book_id)->with('success', 'Emprunt enregistré.');
    }

    public function update(Request $request, Loan $loan)
    {
        $request->validate([
            'date_retour' => 'required|date',
        ]);

        $loan->update(['date_retour' => $request->date_retour]);

        return redirect()->route('books.show', $loan->book_id)->with('success', 'Emprunt marqué comme rendu.');
    }
}