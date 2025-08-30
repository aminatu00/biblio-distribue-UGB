<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OuvrageUGB;
use App\Models\PretUGB;
use App\Models\EtudiantUGB;

use App\Models\AuteurUGB;
use Illuminate\Http\JsonResponse;


class UGBApiController extends Controller
{

     public function indexAut(): JsonResponse
    {
        $auteurs = AuteurUGB::select('idAut', 'nom_auteur')->get();

        return response()->json($auteurs);
    }

    public function index()
    {
        $etudiants = EtudiantUGB::all();

        return response()->json($etudiants);
    }
    
    public function getOuvrageById($id)
{
    $ouvrage = OuvrageUGB::find($id);

    if ($ouvrage) {
        return response()->json([
            'idOuv' => $ouvrage->idOuv,
            'titre' => $ouvrage->titre,
            'editeur' => $ouvrage->editeur,
            'annee' => $ouvrage->annee,
            'domaine' => $ouvrage->domaine,
            'stock' => $ouvrage->stock,
            'nom_auteur' => optional($ouvrage->auteur)->nom_auteur ?? 'Auteur inconnu',
        ]);
    }

    return response()->json(['message' => 'Ouvrage introuvable'], 404);
}

    public function empruntDepuisUAD(Request $request)
    {
        $validated = $request->validate([
            'idEtud' => 'required|integer',
            'nomEtud' => 'required|string',
            'idOuv' => 'required|integer',
        ]);

        $ouvrage = OuvrageUGB::find($validated['idOuv']);

        if (!$ouvrage || $ouvrage->stock <= 0) {
            return response()->json(['message' => 'Ouvrage indisponible ou introuvable'], 404);
        }

        PretUGB::create([
            'idOuv' => $validated['idOuv'],
            'idEtud' => $validated['idEtud'],
            'date_emprunt' => now(),
        ]);

        $ouvrage->decrement('stock');

        return response()->json(['message' => 'Emprunt validé à UGB depuis UAD']);
    }

public function tousLesOuvrages()
{
    $ouvrages = OuvrageUGB::with('auteur')->get();

    $ouvrages = $ouvrages->map(function ($ouvrage) {
        return [
            'idOuv' => $ouvrage->idOuv,
            'titre' => $ouvrage->titre,
            'editeur' => $ouvrage->editeur,
            'annee' => $ouvrage->annee,
            'domaine' => $ouvrage->domaine,
            'stock' => $ouvrage->stock,
            'nom_auteur' => $ouvrage->auteur->nom_auteur ?? 'Auteur inconnu',
            'site' => 'UGB', // ou 'UAD' si c’est le cas
             'image' => $ouvrage->image 
                ? asset('storage/' . $ouvrage->image) 
                : null,
        ];
    });

    return response()->json($ouvrages);
}


    public function decrementStock(Request $request)
    {
        $ouvrage = OuvrageUGB::find($request->idOuv);

        if (!$ouvrage || $ouvrage->stock <= 0) {
            return response()->json(['message' => 'Stock insuffisant'], 400);
        }

        $ouvrage->decrement('stock');
        return response()->json(['message' => 'Stock mis à jour']);
    }

    public function majStock(Request $request)
{
    $request->validate(['idOuv' => 'required|integer']);

    $ouvrage = OuvrageUGB::find($request->idOuv);

    if (!$ouvrage) {
        return response()->json(['message' => 'Ouvrage introuvable.'], 404);
    }

    if ($ouvrage->stock <= 0) {
        return response()->json(['message' => 'Stock insuffisant.'], 400);
    }

    $ouvrage->decrement('stock');

    return response()->json(['message' => 'Stock mis à jour avec succès.']);
}



}
