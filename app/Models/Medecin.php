<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medecin extends Model
{
    use HasFactory;

    protected $table = 'medecins';
    protected $primaryKey = 'id_medecin';

    protected $fillable = [
        'nom',
        'prenom',
        'specialite',
        'telephone',
        'email',
    ];

    // Relations
    public function consultations()
    {
        return $this->hasMany(Consultation::class, 'id_medecin', 'id_medecin');
    }

    public function dossiers()
    {
        return $this->hasMany(Dossier::class, 'id_medecin', 'id_medecin');
    }

    public function patients()
    {
        return $this->hasManyThrough(
            Patient::class,
            Consultation::class,
            'id_medecin',
            'id_patient',
            'id_medecin',
            'id_patient'
        );
    }

    // Accesseurs
    public function getNomCompletAttribute()
    {
        return "Dr. {$this->prenom} {$this->nom}";
    }
}

