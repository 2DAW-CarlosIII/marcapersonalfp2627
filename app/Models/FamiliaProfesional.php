<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FamiliaProfesional extends Model
{
    protected $table = 'familias_profesionales';

    public function ciclos()
    {
        return $this->hasMany(CicloFormativo::class, 'familia_profesional_id');
    }
}
