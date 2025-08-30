<?php

namespace App\Http\Controllers;

use App\Models\EtudiantUGB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;



class AdminController extends Controller
{
   public function allEtudiants()
{
    // Étudiants UGB (locaux)
    $etudiantsUgb = EtudiantUGB::all()->map(function ($etudiant) {
        return [
                'identifiant' => $etudiant->identifiant,  // ou $etudiant->idEtud
            'nom' => $etudiant->nom,
            'adresse' => $etudiant->adresse,
            'universite' => 'UGB',
            'specialite' => $etudiant->specialite,
            'nbreEmprunts' => $etudiant->prets()->count(),
        ];
    });

    $etudiantsUad = [];

    try {
        $url = env('UAD_API_URL') . '/api/etudiants';
        Log::info("Appel API UAD à l'URL : " . $url);

        $response = Http::get($url);

        Log::info("Code réponse API UAD : " . $response->status());
        Log::info("Corps réponse API UAD : " . $response->body());

        if ($response->successful()) {
            $etudiantsUad = collect($response->json())->map(function ($etudiant) {
                return [
                     'identifiant' => $etudiant['identifiant'], // ou 'id', selon l’API
                    'nom' => $etudiant['nom'],
                    'adresse' => $etudiant['adresse'],
                    'universite' => 'UAD',
                    'specialite' => $etudiant['specialite'],
                    'nbreEmprunts' => $etudiant['nbreEmprunts'],
                ];
            });
        } else {
            Log::error("Réponse API UAD non réussie : " . $response->status());
        }
    } catch (\Exception $e) {
        Log::error("Erreur lors de l'appel API UAD : " . $e->getMessage());
    }

    $etudiants = $etudiantsUgb->merge($etudiantsUad);

    return view('admin.all-etudiants', compact('etudiants'));
}

}
