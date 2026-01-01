<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sessione extends Model
{
    protected $primaryKey = 'codeSess';
    public $incrementing = false;
    protected $fillable = ['codeSess','nomSess','dateDebutSess','dateFinSess'];

    public function formations(){
        return $this->hasMany(Formation::class , 'codeSess' , 'codeSess');
    }
}
