<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model{   
    protected $fillable = ['NumCINEtu','codeForm','nomEtu','prenomEtu','adresseEtu','villeEtu','niveauEtu'];

    public function formation(){
        return $this->belongsTo(Formation::class, 'codeForm', 'codeForm');
    }

}
