<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipoImagen extends Model
{
    protected $table = 'equipo_imagenes';

    protected $fillable = ['equipo_id', 'ruta'];

    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class);
    }
}