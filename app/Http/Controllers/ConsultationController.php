<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Patient;
use App\Models\Medecin;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index()
    {
        $consultations = Consultation::with(['patient', 'medecin'])->paginate(10);
        return view('consultations.index', compact('consultations'));
    }

    public function create()
    {
        $patients = Patient::all();
        $medecins = Medecin::all();
        return view('consultations.create', compact('patients', 'medecins'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'medecin_id' => 'required|exists:medecins,id',
            'date' => 'nullable|date',
            'resume' => 'nullable|string',
        ]);

        $consultation = Consultation::create([
            'patient_id' => $validated['patient_id'],
            'medecin_id' => $validated['medecin_id'],
            'date' => $validated['date'] ?? now(),
            'resume' => $validated['resume'] ?? null,
        ]);

        return redirect()->route('consultations.show', $consultation)->with('success', 'Consultation créée.');
    }

    public function show(Consultation $consultation)
    {
        $consultation->load(['patient', 'medecin', 'dossier']);
        return view('consultations.show', compact('consultation'));
    }

    public function edit(Consultation $consultation)
    {
        $patients = Patient::all();
        $medecins = Medecin::all();
        return view('consultations.edit', compact('consultation', 'patients', 'medecins'));
    }

    public function update(Request $request, Consultation $consultation)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'medecin_id' => 'required|exists:medecins,id',
            'date' => 'nullable|date',
            'resume' => 'nullable|string',
        ]);

        $consultation->update($validated);

        return redirect()->route('consultations.show', $consultation)->with('success', 'Consultation mise à jour.');
    }

    public function destroy(Consultation $consultation)
    {
        $consultation->delete();
        return redirect()->route('consultations.index')->with('success', 'Consultation supprimée.');
    }
}
