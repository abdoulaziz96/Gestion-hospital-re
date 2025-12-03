<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $table = 'patients';
    protected $primaryKey = 'id_patient';

    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'age',
        'email',
        'statut',
        'id_salle',
    ];

    protected $casts = [
        'age' => 'integer',
    ];

    // Relations
    public function salle()
    {
        return $this->belongsTo(Salle::class, 'id_salle', 'id_salle');
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class, 'id_patient', 'id_patient');
    }

    public function dossiers()
    {
        return $this->hasMany(Dossier::class, 'id_patient', 'id_patient');
    }

    // Accesseurs
    public function getNomCompletAttribute()
    {
        return "{$this->prenom} {$this->nom}";
    }

    // Scopes
    public function scopeHospitalises($query)
    {
        return $query->where('statut', 'hospitalise');
    }

    public function scopeEnConsultation($query)
    {
        return $query->where('statut', 'en_consultation');
    }
}