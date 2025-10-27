<?php

namespace App\Http\Controllers;

use App\Models\Affecter;
use Illuminate\Http\Request;

class AffecterController extends Controller
{
    // GET /api/affectations
    public function index()
    {
        // On récupère toutes les affectations avec leur employé
        return response()->json(
            Affecter::with('employe')->get()
        );
    }

    // POST /api/affectations
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'numAffect' => 'required|string|unique:affecter',
            'numEmp' => 'required|exists:employe,numEmp',
            'AncienLieu' => 'required|string',
            'NouveauLieu' => 'required|string',
            'dateAffect' => 'required|date',
            'datePriseService' => 'required|date|after_or_equal:dateAffect',
        ]);

        // Création de l'affectation
        $affectation = Affecter::create($validated);

        return response()->json($affectation->load('employe'), 201);
    }

    // GET /api/affectations/{numAffect}
    public function show($numAffect)
    {
        return response()->json(
            Affecter::with('employe')->findOrFail($numAffect)
        );
    }

    // PUT /api/affectations/{numAffect}
    public function update(Request $request, $numAffect)
    {
        $affectation = Affecter::findOrFail($numAffect);
        $affectation->update($request->all());

        return response()->json($affectation->load('employe'));
    }

    // DELETE /api/affectations/{numAffect}
    public function destroy($numAffect)
    {
        Affecter::destroy($numAffect);
        return response()->json(['message' => 'Affectation supprimée']);
    }
}
