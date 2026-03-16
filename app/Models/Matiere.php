<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Matiere extends Model
{
    //le nom de la table dans la base de donnee
    protected $table = 'matieres';
  //cle primaire
    protected $primaryKey = 'id';

    protected $fillable = [
        'nom',
    ];

   public function notes( ):HasMany{
        return $this->hasMany(Note::class);
   }

}
