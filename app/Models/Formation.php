<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    protected $primaryKey = 'codeForm';
    public $incrementing = false;
    
    protected $fillable = [
        'codeForm',
        'codeSess',
        'titreForm',
        'dureeForm',
        'prixForm',
    ];

    public function etudiants (){
        return $this->hasMany(Etudiant::class,'codeForm','codeForm');
    }

    public function specialites(){
        return $this->hasMany(Specialite::class , 'codeForm','codeForm');
    }

    public function session(){
        return $this->belongsTo(Sessione::class , 'codeSess' , 'codeSess');
    }

}
