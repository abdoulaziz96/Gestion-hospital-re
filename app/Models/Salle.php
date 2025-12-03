<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salle extends Model
{
    use HasFactory;

    protected $table = 'salles';
    protected $primaryKey = 'id_salle';

    protected $fillable = [
        'type',
        'numero',
        'statut',
        'capacite',
    ];

    protected $casts = [
        'capacite' => 'integer',
    ];

    // Relations
    public function patients()
    {
        return $this->hasMany(Patient::class, 'id_salle', 'id_salle');
    }
}