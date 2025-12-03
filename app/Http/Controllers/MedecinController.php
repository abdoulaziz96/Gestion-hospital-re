<?php

namespace App\Http\Controllers;

use App\Models\Medecin;
use Illuminate\Http\Request;

class MedecinController extends Controller
{
    public function index()
    {
        $medecins = Medecin::paginate(10);
        return view('medecins.index', compact('medecins'));
    }

    public function create()
    {
        return view('medecins.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'specialite' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:medecins,email',
            'telephone' => 'nullable|string|max:20',
        ]);

        $medecin = Medecin::create($validated);

        return redirect()->route('medecins.show', $medecin)->with('success', 'Médecin ajouté avec succès.');
    }

    public function show(Medecin $medecin)
    {
        return view('medecins.show', compact('medecin'));
    }

    public function edit(Medecin $medecin)
    {
        return view('medecins.edit', compact('medecin'));
    }

    public function update(Request $request, Medecin $medecin)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'specialite' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:medecins,email,' . $medecin->id,
            'telephone' => 'nullable|string|max:20',
        ]);

        $medecin->update($validated);

        return redirect()->route('medecins.show', $medecin)->with('success', 'Médecin mis à jour avec succès.');
    }

    public function destroy(Medecin $medecin)
    {
        $medecin->delete();
        return redirect()->route('medecins.index')->with('success', 'Médecin supprimé.');
    }
}
