<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use Illuminate\Http\Request;

class EmployeController extends Controller
{
    // GET /api/employes
    public function index()
    {
        // On récupère tous les employés avec leur lieu associé
        return response()->json(Employe::with('lieu')->get());
    }

    // POST /api/employes
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'numEmp' => 'required|string|unique:employe',
            'civilite' => 'required|in:Mr,Mlle,Mme',
            'Nom' => 'required|string',
            'Prenom' => 'required|string',
            'mail' => 'nullable|email',
            'poste' => 'required|string',
            'idlieu' => 'required|exists:lieu,idlieu',
        ]);

        // Création de l'employé
        $employe = Employe::create($validated);

        // Retourner l'employé en JSON avec son lieu
        return response()->json($employe->load('lieu'), 201);
    }

    // GET /api/employes/{numEmp}
    public function show($numEmp)
    {
        // Récupérer un employé précis avec son lieu
        return response()->json(
            Employe::with('lieu')->findOrFail($numEmp)
        );
    }

    // PUT /api/employes/{numEmp}
    public function update(Request $request, $numEmp)
    {
        $employe = Employe::findOrFail($numEmp);
        $employe->update($request->all());

        return response()->json($employe->load('lieu'));
    }

    // DELETE /api/employes/{numEmp}
    public function destroy($numEmp)
    {
        Employe::destroy($numEmp);
        return response()->json(['message' => 'Employé supprimé']);
    }

    public function search(Request $request){
        $query = $request->input('query');
        $employes = Employe::where('Nom', 'LIKE', "%{$query}%")
            ->orWhere('Prenom', 'LIKE', "%{$query}%")
            ->get();

            return response()->json($employes);
    }
}
