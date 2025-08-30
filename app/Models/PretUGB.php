<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PretUGB extends Model
{
    protected $table = 'prets';
    protected $primaryKey = 'idPret';
    protected $fillable = ['idOuv', 'idEtud', 'date_emprunt', 'date_retour','site'];
    protected $connection = 'mysql';

    protected $casts = [
    'date_emprunt' => 'datetime',
    'date_retour' => 'datetime',
];

  // Modèle Pret
public function ouvrage()
{
    return $this->belongsTo(OuvrageUGB::class, 'idOuv', 'idOuv');
}

public function etudiant()
{
    return $this->belongsTo(EtudiantUGB::class, 'idEtud', 'idEtud');
}

}