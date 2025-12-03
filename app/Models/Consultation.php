<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    protected $table = 'consultations';
    protected $primaryKey = 'id_consultation';

    protected $fillable = [
        'id_patient',
        'id_medecin',
        'id_dossier',
        'date_consultation',
        'motif',
        'type',
    ];

    protected $casts = [
        'date_consultation' => 'datetime',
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

    public function dossier()
    {
        return $this->belongsTo(Dossier::class, 'id_dossier', 'id_dossier');
    }

    // Scopes
    public function scopeUrgences($query)
    {
        return $query->where('type', 'urgence');
    }

    public function scopeProgrammees($query)
    {
        return $query->where('type', 'programmee');
    }

    public function scopeAujourdhui($query)
    {
        return $query->whereDate('date_consultation', today());
    }
}
