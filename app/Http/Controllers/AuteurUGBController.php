<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AuteurUGB;

class AuteurUGBController extends Controller
{
    public function index()
    {
        $auteurs = AuteurUGB::all();
        return view('auteursugb.index', compact('auteurs'));
    }

    public function create()
    {
        return view('auteursugb.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_auteur' => 'required|string|max:100',
        ]);

        AuteurUGB::create($request->all());
        return redirect()->route('auteursugb.index')->with('success', 'Auteur UGB ajouté.');
    }

    public function edit($id)
    {
        $auteur = AuteurUGB::findOrFail($id);
        return view('auteursugb.edit', compact('auteur'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom_auteur' => 'required|string|max:100',
        ]);

        $auteur = AuteurUGB::findOrFail($id);
        $auteur->update($request->all());

        return redirect()->route('auteursugb.index')->with('success', 'Auteur modifié.');
    }

    public function destroy($id)
    {
        $auteur = AuteurUGB::findOrFail($id);
        $auteur->delete();
        return redirect()->route('auteursugb.index')->with('success', 'Auteur supprimé.');
    }
}
