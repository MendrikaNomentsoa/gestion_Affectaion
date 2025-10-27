<?php

namespace App\Http\Controllers;

use App\Models\Lieu;
use Illuminate\Http\Request;

class LieuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Lieu::with('employes')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
     // POST /api/lieux
    public function store(Request $request)
    {
        $validated = $request->validate([
            'idLieu' => 'required|string|unique:lieu',
            'design' => 'required|string',
            'province' => 'required|string',
            
        ]);

        $lieu = Lieu::create($validated);

        return response()->json($lieu);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $idLieu)
    {
        return response()->json(
            Lieu::with('employes')->findOrFail($idLieu)
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $idLieu)
    {
        $lieu = Lieu::findOrFail($idLieu);
        $lieu->update($request->all());
        
        return response()->json($lieu);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $idLieu)
    {
        Lieu::destroy($idLieu);
        
        return response()->json(['message' => 'Lieu supprmier']);
    }
}
