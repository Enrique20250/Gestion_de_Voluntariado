<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inscripcion extends Model
{
     protected $table = 'inscripciones';
     protected $fillable = [
        'user_id',
        'actividad_id',
        'motivo',
        'estado',
    ];
    public function usuario(): BelongsTo
    {
    return $this->belongsTo(User::class, 'user_id');
    }
    public function actividad(): BelongsTo
    {
    return $this->belongsTo(Actividad::class);
    }
}
