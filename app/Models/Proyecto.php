<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Proyecto extends Model
{
    protected $fillable = ['docente_id', 'nombre', 'dominio', 'metadatos'];

    protected function casts(): array
    {
        return [
            'metadatos' => 'array',
        ];
    }

    public function docente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'docente_id');
    }

    public function participantes(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }
}
