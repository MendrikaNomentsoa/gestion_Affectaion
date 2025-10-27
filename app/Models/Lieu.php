<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lieu extends Model
{
    use HasFactory;

    protected $table = 'lieu';  // si la table est vraiment nommée 'LIEU'
    protected $primaryKey = 'idLieu'; // cle primaire
    public $incrementing = false; //pas de auto-incrementation car id-string
    protected $keyType = 'string'; // type de l'Id

    protected $fillable = [
        'idLieu',
        'design',
        'province',
    ]; // permet d'interagir avec les colonne (autoriser les colonne du table a ce remblir automatiquement)

    public function employes(){
        return $this->hasMany(Employe::class,'idLieu', 'idLieu');
    }


}
