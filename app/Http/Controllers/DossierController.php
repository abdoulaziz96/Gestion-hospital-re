<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\Patient;
use App\Models\Medecin;
use App\Models\Consultation;
use Illuminate\Http\Request;

class DossierController extends Controller
{
    public function index()
    {
        $dossiers = Dossier::with(['patient', 'medecin', 'consultation'])->paginate(10);
        return view('dossiers.index', compact('dossiers'));
    }

    public function create()
    {
        $patients = Patient::all();
        $medecins = Medecin::all();
        $consultations = Consultation::all();
        return view('dossiers.create', compact('patients', 'medecins', 'consultations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'medecin_id' => 'required|exists:medecins,id',
            'consultation_id' => 'nullable|exists:consultations,id',
            'consultation' => 'nullable|string',
            'prescription' => 'nullable|string',
            'examen' => 'nullable|string',
            'traitement' => 'nullable|string',
        ]);

        $dossier = Dossier::create($validated);

        return redirect()->route('dossiers.show', $dossier)->with('success', 'Dossier médical créé.');
    }

    public function show(Dossier $dossier)
    {
        $dossier->load(['patient', 'medecin', 'consultation']);
        return view('dossiers.show', compact('dossier'));
    }

    public function edit(Dossier $dossier)
    {
        $patients = Patient::all();
        $medecins = Medecin::all();
        $consultations = Consultation::all();
        return view('dossiers.edit', compact('dossier', 'patients', 'medecins', 'consultations'));
    }

    public function update(Request $request, Dossier $dossier)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'medecin_id' => 'required|exists:medecins,id',
            'consultation_id' => 'nullable|exists:consultations,id',
            'consultation' => 'nullable|string',
            'prescription' => 'nullable|string',
            'examen' => 'nullable|string',
            'traitement' => 'nullable|string',
        ]);

        $dossier->update($validated);

        return redirect()->route('dossiers.show', $dossier)->with('success', 'Dossier médical mis à jour.');
    }

    public function destroy(Dossier $dossier)
    {
        $dossier->delete();
        return redirect()->route('dossiers.index')->with('success', 'Dossier supprimé.');
    }
}
