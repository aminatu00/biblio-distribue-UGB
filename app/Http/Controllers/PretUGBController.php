<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PretUGB;
use App\Models\EtudiantUGB;
use App\Models\OuvrageUGB;
use Illuminate\Support\Facades\Http;


class PretUGBController extends Controller
{


public function create()
{
    $etudiants = EtudiantUGB::all();
    $ouvrages = OuvrageUGB::where('stock', '>', 0)->get();
    return view('pretsugb.create', compact('etudiants', 'ouvrages'));
}

public function store(Request $request)
{
    $request->validate([
        'idOuv' => 'required|exists:ouvrages_ugb,idOuv',
        'idEtud' => 'required|exists:etudiants_ugb,idEtud',
        'date_emprunt' => 'required|date',
        'site' => 'required|in:UGB,UAD',
    ]);

    $etudiant = EtudiantUGB::findOrFail($request->idEtud);

    // Vérifier limite d'emprunts (par exemple 3)
    if ($etudiant->nbreEmprunts >= 3) {
        return back()->withErrors(['emprunts' => 'Limite d’emprunts atteinte. Veuillez retourner un livre avant d’en emprunter un autre.']);
    }

    $ouvrage = OuvrageUGB::findOrFail($request->idOuv);

    if ($ouvrage->stock <= 0) {
        return back()->withErrors(['stock' => 'Stock insuffisant']);
    }

    // Créer le prêt
    PretUGB::create([
        'idOuv' => $ouvrage->idOuv,
        'idEtud' => $etudiant->idEtud,
        'date_emprunt' => $request->date_emprunt,
        'site' => $request->site,
    ]);

    // Mettre à jour stock et nombre d'emprunts
    $ouvrage->decrement('stock');
    $etudiant->increment('nbreEmprunts');

    return redirect()->route('pretsugb.index')->with('success', 'Emprunt enregistré avec succès.');
}


// public function edit($id)
// {
//     $pret = PretUGB::findOrFail($id);
//     return view('pretsugb.edit', compact('pret'));
// }

public function index()
{
    $prets = PretUGB::with('etudiant')->get();

    foreach ($prets as $pret) {
        if ($pret->site === 'UGB') {
            // Cas UGB : chercher en base locale
            $ouvrage = \App\Models\OuvrageUGB::find($pret->idOuv);
            $pret->setAttribute('titre', $ouvrage?->titre ?? 'Inconnu (UGB)');
        } elseif ($pret->site === 'UAD') {
            // Cas UAD : appel API vers UAD pour récupérer le titre
            try {
                $response = Http::get(env('UAD_API_URL') . '/api/uads/ouvrage/' . $pret->idOuv);

                if ($response->successful()) {
                    $data = $response->json();
                    $pret->setAttribute('titre', $data['titre'] ?? 'Inconnu (UAD)');
                } else {
                    $pret->setAttribute('titre', 'Erreur API (UAD)');
                }
            } catch (\Exception $e) {
                $pret->setAttribute('titre', 'Erreur connexion UAD');
            }
        }
    }

    return view('pretsugb.index', compact('prets'));
}



public function edit($id)
{
    $pret = PretUGB::findOrFail($id);
    return view('pretsugb.edit', compact('pret'));
}

public function update(Request $request, $id)
{
    $pret = PretUGB::findOrFail($id);

    // Empêcher double retour
    if ($pret->date_retour) {
        return redirect()->route('pretsugb.index')->with('success', 'Ce prêt a déjà été retourné.');
    }

    // Enregistrer la date de retour
    $pret->date_retour = now();
    $pret->save();

    $etudiant = EtudiantUGB::find($pret->idEtud);

    // 🔁 Cas 1 : livre emprunté à UGB
    if ($pret->site === 'UGB') {
        $ouvrage = OuvrageUGB::find($pret->idOuv);
        if ($ouvrage) {
            $ouvrage->increment('stock');
        }
    }

    // 🌐 Cas 2 : livre emprunté à UAD, on appelle l'API de retour UAD
    elseif ($pret->site === 'UAD') {
        try {
            $response = \Illuminate\Support\Facades\Http::post(env('UAD_API_URL') . '/api/uad/retourner', [
                'idOuv' => $pret->idOuv,
            ]);

            if (!$response->successful()) {
                return back()->withErrors(['Erreur UAD : ' . $response->status()]);
            }
        } catch (\Exception $e) {
            return back()->withErrors(['Erreur de communication avec UAD : ' . $e->getMessage()]);
        }
    }

    // Diminuer le nombre de livres empruntés de l'étudiant
    if ($etudiant && $etudiant->nbreEmprunts > 0) {
        $etudiant->decrement('nbreEmprunts');
    }

    return redirect()->route('pretsugb.index')->with('success', 'Retour enregistré avec succès.');
}


public function destroy($id)
{
    $pret = PretUGB::findOrFail($id);
    $pret->delete();
    return redirect()->route('pretsugb.index')->with('success', 'Prêt supprimé.');
}


}