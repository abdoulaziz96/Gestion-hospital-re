<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dossier extends Model
{
    use HasFactory;

    protected $table = 'dossiers';
    protected $primaryKey = 'id_dossier';

    protected $fillable = [
        'id_patient',
        'id_medecin',
        'consultation',
        'prescription',
        'examen',
        'traitement',
        'statut',
        'etat',
    ];

    protected $casts = [
        'prescription' => 'array', // Conversion automatique JSON
        'examen' => 'array',
    ];

    // Relations
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'id_patient', 'id_patient');
    }

    public function medecin()
    {
        return $this->belongsTo(Medecin::class, 'id_medecin', 'id_medecin');
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class, 'id_dossier', 'id_dossier');
    }

    // Accesseurs pour la pharmacie (vue)
    public function getMedicamentsPrescrisAttribute()
    {
        return $this->prescription ?? [];
    }

    // Accesseurs pour les examens
    public function getExamensDemandesAttribute()
    {
        return $this->examen ?? [];
    }

    // Scopes
    public function scopeEnCours($query)
    {
        return $query->where('statut', 'en_cours');
    }

    public function scopeTermines($query)
    {
        return $query->where('statut', 'termine');
    }
}
