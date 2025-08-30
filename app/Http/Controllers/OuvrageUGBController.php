<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OuvrageUGB;
use App\Models\AuteurUGB;
use App\Models\Auteur;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http; // tout en haut du fichier

use Illuminate\Support\Facades\Log;

class OuvrageUGBController extends Controller
{

    public function ouvragesParIds(Request $request)
{
    $ids = explode(',', $request->query('ids', ''));

$ouvrages = OuvrageUGB::whereIn('idOuv', $ids)->get(['idOuv', 'titre', 'image']);

    return response()->json($ouvrages);
}

public function index()
{
$ouvrages = OuvrageUGB::with('auteur')->get();
return view('ouvragesugb.index', compact('ouvrages'));
}

public function create()
{
    // Récupération des auteurs UAD (locaux)
    $auteursUGB = AuteurUGB::all()->map(function ($auteur) {
        $auteur->source = 'UGB';
        return $auteur;
    });

    // Récupération des auteurs UGB (API)
    $auteursUgb = collect();

    $apiUrl = env('UAD_API_URL');

    // if (!$apiUrl) {
    //     Log::error("UGB_API_URL n'est pas défini dans .env");
    // } else {
    //     try {
    //         $response = Http::timeout(5)->get($apiUrl . '/api/auteurs');
    //         if ($response->successful()) {
    //             $json = $response->json();
    //             if (is_array($json)) {
    //                 $auteursUgb = collect($json)->map(function ($item) {
    //                     if (isset($item['idAut']) && isset($item['nom_auteur'])) {
    //                         return (object) [
    //                             'idAut' => $item['idAut'],
    //                             'nom_auteur' => $item['nom_auteur'],
    //                             'source' => 'UGB',
    //                         ];
    //                     }
    //                     return null;
    //                 })->filter();
    //             }
    //         } else {
    //             Log::error("Erreur HTTP API UGB: " . $response->status());
    //         }
    //     } catch (\Exception $e) {
    //         Log::error("Exception lors de la requête API UGB: " . $e->getMessage());
    //     }
    // }

    // Fusionner les collections
    $auteurs = $auteursUGB;

    // Debug - vérifie bien que tu as les 2 listes
    // dd($auteurs);

    return view('ouvragesugb.create', compact('auteurs'));
}



public function store(Request $request)
{
    $data = $request->validate([
        'titre' => 'required|string',
        'idAut' => 'required|exists:auteurs,idAut',
        'editeur' => 'nullable|string',
        'annee' => 'nullable|string',
        'domaine' => 'nullable|string',
        'stock' => 'required|integer',
        'site' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('ouvrages', 'public');
    }

    OuvrageUGB::create($data);

    return redirect()->route('ouvragesugb.index')->with('success', 'Ouvrage ajouté avec image !');
}


public function edit($id)
{
    $ouvrage = OuvrageUGB::findOrFail($id);
    $auteurs = AuteurUGB::all();
    return view('ouvragesugb.edit', compact('ouvrage', 'auteurs'));
}

public function update(Request $request, $id)
{
    $ouvrage = OuvrageUGB::findOrFail($id);

    $data = $request->validate([
        'titre' => 'required|string',
        'idAut' => 'required|exists:auteurs,idAut',
        'editeur' => 'nullable|string',
        'annee' => 'nullable|string',
        'domaine' => 'nullable|string',
        'stock' => 'required|integer',
        'site' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('ouvrages', 'public');
    }

    $ouvrage->update($data);

    return redirect()->route('ouvragesugb.index')->with('success', 'Ouvrage mis à jour avec image !');
}

public function destroy($id)
{
    $ouvrage = OuvrageUGB::findOrFail($id);
    $ouvrage->delete();
    return redirect()->route('ouvragesugb.index')->with('success', 'Ouvrage UGB supprimé.');
}


}