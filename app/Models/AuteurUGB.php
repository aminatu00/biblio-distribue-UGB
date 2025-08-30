<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuteurUGB extends Model
{
    protected $table = 'auteurs';
    protected $primaryKey = 'idAut';
    protected $fillable = ['nom_auteur'];
    protected $connection = 'mysql'; // Connexion vers la base UGB


     public function ouvrages()
    {
        return $this->hasMany(OuvrageUGB::class, 'idAut', 'idAut');
    }
}

