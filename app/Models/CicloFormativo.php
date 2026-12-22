<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CicloFormativo extends Model
{
    protected $table = 'ciclos_formativos';

    public function familia()
    {
        return $this->belongsTo(FamiliaProfesional::class, 'familia_id');
    }

    public function modulos()
    {
        return $this->hasMany(ModuloFormativo::class, 'ciclo_id');
    }
}
