<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    //cle primaire
    protected $primaryKey = 'id';
    //les element de la table note qui sont modifiable
    protected $fillable = [
        'user_id',
        'matiere_id',
        'note',
    ];
    protected $hidden = [
       
    ];
    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
    public function matiere(): BelongsTo{
        return $this->belongsTo(Matiere::class);
    }
     
}
