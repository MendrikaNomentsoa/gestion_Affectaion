<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Affecter extends Model
{
    protected $table = 'affecter';
    protected $primaryKey = 'numAffect';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'numAffect',
        'numEmp',
        'AncienLieu',
        'NouveauLieu',
        'dateAffect',
        'datePriseService',
    ];

    public function employe(){
        return $this->belongsTo(Employe::class, 'numEmp', 'numEmp');
    }

}
