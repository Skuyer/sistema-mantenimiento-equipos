<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoMantenimiento extends Model
{
    protected $table = 'tipos_mantenimiento';

    protected $fillable = ['nombre'];

    public function equipos()
    {
        return $this->belongsToMany(Equipo::class, 'equipo_mantenimiento')
                    ->withPivot('descripcion');
    }
}