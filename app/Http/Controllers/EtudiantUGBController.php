<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EtudiantUGB;
use Illuminate\Support\Facades\Hash;
use App\Models\PretUGB;

use Illuminate\Support\Facades\Http; // N'oublie pas
use App\Models\Ouvrage;

use App\Models\OuvrageUGB;
use App\Models\Pret;

class EtudiantUGBController extends Controller


{


    public function dashboard()
{
    $etudiant = EtudiantUGB::find(session('etudiant_ugb'));
      if (!$etudiant) {
        return redirect()->route('login.ugb')->withErrors(['message' => 'Session expirée. Veuillez vous reconnecter.']);
    }
    return view('etudiantsugb.dashboard', compact('etudiant'));
}




public function bibliotheque()
{
    // 1. Ouvrages locaux UGB
    $ouvragesUGB = OuvrageUGB::where('stock', '>', 0)
        ->with('auteur')
        ->get()
        ->map(function ($item) {
            $item->site = 'UGB';
            return $item;
        });

    // 2. Appel API UAD pour ses ouvrages
    try {
        $response = Http::get(env('UAD_API_URL') . '/api/uad/ouvrages');

        if ($response->successful()) {
            $ouvragesUAD = collect($response->json())->map(function ($item) {
                $ouvrage = new \stdClass();
                $ouvrage->idOuv      = $item['idOuv'] ?? null;
                $ouvrage->titre      = $item['titre'] ?? '';
                $ouvrage->nom_auteur = $item['nom_auteur'] ?? '';
                $ouvrage->editeur    = $item['editeur'] ?? '';
                $ouvrage->annee      = $item['annee'] ?? '';
                $ouvrage->domaine    = $item['domaine'] ?? '';
                $ouvrage->stock      = $item['stock'] ?? 0;
                $ouvrage->site       = 'UAD';
                $ouvrage->image      = $item['image'] ?? null;
                return $ouvrage;
            });
        } else {
            $ouvragesUAD = collect();
        }
    } catch (\Exception $e) {
        $ouvragesUAD = collect();
    }

    // 3. Fusionner les deux collections
    $ouvrages = $ouvragesUGB->concat($ouvragesUAD);

    // 4. Récupérer l'étudiant connecté (exemple)
    $etudiant = EtudiantUGB::find(session('etudiant_ugb'));

    // 5. Retourner la vue avec la liste fusionnée
    return view('etudiantsugb.bibliotheque', compact('ouvrages', 'etudiant'));
}


public function emprunter($id)
{
    $etudiant = EtudiantUGB::find(session('etudiant_ugb'));

    if (!$etudiant || $etudiant->nbreEmprunts >= 3) {
        return back()->withErrors(['message' => 'Limite d’emprunts atteinte ou session expirée.']);
    }

    $ouvrage = OuvrageUGB::find($id);
    if (!$ouvrage || $ouvrage->stock <= 0) {
        return back()->withErrors(['message' => 'Ouvrage indisponible.']);
    }

    // Enregistrer le prêt
    PretUGB::create([
        'idOuv' => $ouvrage->idOuv,
        'idEtud' => $etudiant->idEtud,
        'date_emprunt' => now(),
        'site' => 'UGB',
    ]);

    // Mettre à jour stock et emprunts
    $ouvrage->decrement('stock');
    $etudiant->increment('nbreEmprunts');

    return redirect()->route('bibliotheque.ugb')->with('success', 'Emprunt effectué avec succès !');
}



    public function login(Request $request)
{
    $etudiant = EtudiantUGB::where('identifiant', $request->identifiant)->first();

    if ($etudiant && Hash::check($request->password, $etudiant->password)) {
        session(['etudiant_ugb' => $etudiant->idEtud]);
        return redirect()->route('etudiantsugb.dashboard');
    }

    return back()->withErrors(['identifiant' => 'Identifiant ou mot de passe incorrect.']);
}

    public function index()
    {
        $etudiants = EtudiantUGB::all();
        return view('etudiantsugb.index', compact('etudiants'));
    }

    public function create()
    {
        return view('etudiantsugb.create');
    }



public function store(Request $request)
{
    $request->validate([
        'nom' => 'required',
        'adresse' => 'nullable|string',
        'specialite' => 'nullable|string',
        'identifiant' => 'required|unique:etudiants,identifiant',
    ]);

    EtudiantUGB::create([
        'nom' => $request->nom,
        'adresse' => $request->adresse,
        'universite' => 'UGB',
        'specialite' => $request->specialite,
        'identifiant' => $request->identifiant,
        'password' => Hash::make('ugb' . date('Y')), // mot de passe par défaut : ex. ugb2025
        'nbreEmprunts' => 0,
    ]);

    return redirect()->route('etudiantsugb.index')->with('success', 'Étudiant UGB ajouté avec succès !');
}


    public function edit($id)
    {
        $etudiant = EtudiantUGB::findOrFail($id);
        return view('etudiantsugb.edit', compact('etudiant'));
    }

    public function update(Request $request, $id)
    {
        $etudiant = EtudiantUGB::findOrFail($id);
        $etudiant->update($request->all());

        return redirect()->route('etudiantsugb.index')->with('success', 'Étudiant UGB mis à jour');
    }

    public function destroy($id)
    {
        $etudiant = EtudiantUGB::findOrFail($id);
        $etudiant->delete();

        return redirect()->route('etudiantsugb.index')->with('success', 'Étudiant UGB supprimé');
    }

public function mesEmprunts()
{
    $etudiant = EtudiantUGB::find(session('etudiant_ugb'));

    $prets = PretUGB::where('idEtud', $etudiant->idEtud)->get();

    // Séparer prêts UGB et UAD
    $pretsUgb = $prets->where('site', 'UGB');
    $pretsUad = $prets->where('site', 'UAD');

    // Charger ouvrages UGB
    $pretsUgb->load('ouvrage');

    // Récupérer titres UAD via API
    $idsUad = $pretsUad->pluck('idOuv')->unique()->toArray();
    $ouvragesUad = collect();

    if (!empty($idsUad)) {
        try {
            $response = Http::get(env('UAD_API_URL') . '/api/uad/ouvrages-par-ids', [
                'ids' => implode(',', $idsUad)
            ]);

            if ($response->successful()) {
                $ouvragesUad = collect($response->json());
            }
        } catch (\Exception $e) {
            // journaliser ou ignorer
        }
    }

    foreach ($pretsUad as $pret) {
        $data = $ouvragesUad->firstWhere('idOuv', $pret->idOuv);
        $pret->ouvrage = (object)[
            'titre' => $data['titre'] ?? 'Inconnu',
            'image' => $data['image'] ?? null,
        ];
    }

    $prets = $pretsUgb->concat($pretsUad);

    return view('etudiantsugb.mes-emprunts', compact('etudiant', 'prets'));
}


public function emprunterDepuisUAD($id)
{
    $etudiant = EtudiantUGB::find(session('etudiant_ugb'));

    if (!$etudiant || $etudiant->nbreEmprunts >= 3) {
        return back()->withErrors(['message' => 'Limite d’emprunts atteinte ou session expirée.']);
    }

    try {
        $response = Http::post(env('UAD_API_URL') . '/api/uad/emprunter', [
            'idEtud' => $etudiant->idEtud,
            'idOuv' => $id,
            'nomEtud' => $etudiant->nom,
        ]);

        if ($response->successful()) {
            PretUGB::create([
                'idOuv' => $id,
                'idEtud' => $etudiant->idEtud,
                'date_emprunt' => now(),
                'site' => 'UAD',
            ]);

            $etudiant->increment('nbreEmprunts');

            return redirect()->route('bibliotheque.ugb')->with('success', 'Emprunt effectué via UAD !');
        } else {
            return back()->withErrors(['message' => 'Erreur UAD : ' . $response->body()]);
        }
    } catch (\Exception $e) {
        return back()->withErrors(['message' => 'Erreur réseau vers UAD : ' . $e->getMessage()]);
    }
}


}
