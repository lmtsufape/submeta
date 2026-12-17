<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Proponente extends Model
{
    protected $fillable = ['SIAPE', 'cargo', 'vinculo', 'titulacaoMaxima', 'anoTitulacao',
                            'areaFormacao', 'bolsistaProdutividade', 'nivel', 'linkLattes', 'user_id'];
    
    public function user(){
        return $this->belongsTo('App\User');
    }
    public function planoTrabalho() {
        return $this->hasOne('App\Arquivo', 'proponenteId');
    }
    public function trabalhos(){
      return $this->hasMany('App\Trabalho');
  	}

    public function cursos()
    {
        return $this->belongsToMany('App\Curso', 'proponentes_cursos', 'proponente_id');
    }
}
