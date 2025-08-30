<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeUGB;

class EmployeUGBController extends Controller
{


    
    
public function index()
{
$employes = EmployeUGB::all();
return view('employesugb.index', compact('employes'));
}

public function create()
{
    return view('employesugb.create');
}

public function store(Request $request)
{
    $request->validate([
        'nom' => 'required|string',
        'adresse' => 'nullable|string',
        'statut' => 'nullable|string',
        'bibliotheque' => 'required|string',
    ]);

    EmployeUGB::create($request->all());
    return redirect()->route('employesugb.index')->with('success', 'Employé UGB ajouté');
}

public function edit($id)
{
    $employe = EmployeUGB::findOrFail($id);
    return view('employesugb.edit', compact('employe'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'nom' => 'required|string',
        'adresse' => 'nullable|string',
        'statut' => 'nullable|string',
        'bibliotheque' => 'required|string',
    ]);

    $employe = EmployeUGB::findOrFail($id);
    $employe->update($request->all());

    return redirect()->route('employesugb.index')->with('success', 'Employé mis à jour');
}

public function destroy($id)
{
    $employe = EmployeUGB::findOrFail($id);
    $employe->delete();
    return redirect()->route('employesugb.index')->with('success', 'Employé supprimé');
}


}