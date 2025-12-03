<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Salle;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::with('salle')->paginate(10);
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        $salles = Salle::all();
        return view('patients.create', compact('salles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|unique:patients,email',
            'age' => 'nullable|integer',
            'id_salle' => 'nullable|exists:salles,id_salle',
        ]);

        $patient = Patient::create($validated);

        return redirect()->route('patients.show', $patient)->with('success', 'Patient admis avec succès.');
    }

    public function show(Patient $patient)
    {
        $patient->load('salle', 'dossiers');
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        $salles = Salle::all();
        return view('patients.edit', compact('patient', 'salles'));
    }

    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|unique:patients,email,' . $patient->id_patient,
            'age' => 'nullable|integer',
            'id_salle' => 'nullable|exists:salles,id_salle',
        ]);

        $patient->update($validated);

        return redirect()->route('patients.show', $patient)->with('success', 'Patient mis à jour avec succès.');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient supprimé.');
    }
}
