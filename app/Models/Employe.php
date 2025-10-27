<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    use HasFactory;

    protected $table = 'employe';  // si la table est vraiment nommée 'LIEU'
    protected $primaryKey = 'numEmp'; // cle primaire
    public $incrementing = false; //pas de auto-incrementation car id-string
    protected $keyType = 'string'; // type de l'Id

    protected $fillable = [
        'numEmp',
        'civilite',
        'Nom',
        'Prenom',
        'mail',
        'poste',
        'idLieu', // clé étrangère vers Lieu// clé étrangère vers Lieu
    ];

    public function lieu(){
        return $this->belongsTo(Lieu::class, 'idLieu', 'idLieu');
    }

    public function affecter(){
        return $this->hasMany(Affecter::class, 'numEmp', 'numEmp');
    }
}
