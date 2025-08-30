<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OuvrageUGB extends Model
{
    protected $table = 'ouvrages';
    protected $primaryKey = 'idOuv';
    protected $fillable = ['titre', 'idAut', 'editeur', 'annee', 'domaine', 'stock', 'site','image'];
    protected $connection = 'mysql';

    public function auteur()
    {
        return $this->belongsTo(AuteurUGB::class, 'idAut', 'idAut');
        // idAut = clé étrangère dans ouvrages
        // idAut = clé primaire dans auteurs_ugb
    }
//     public function auteur()
// {
//     return $this->belongsTo(AuteurUGB::class, 'idAuteur'); // exemple, adapte la clé étrangère
// }

}