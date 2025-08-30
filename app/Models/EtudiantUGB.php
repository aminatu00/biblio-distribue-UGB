<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EtudiantUGB extends Model
{
    protected $table = 'etudiants';
    protected $primaryKey = 'idEtud';
    protected $fillable = ['nom', 'adresse', 'universite', 'specialite', 'nbreEmprunts','identifiant', 'password'];
    protected $connection = 'mysql';


    public function prets()
{
    return $this->hasMany(\App\Models\PretUGB::class, 'idEtud'); // adapte le nom de clé si nécessaire
}

}