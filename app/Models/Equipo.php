<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Equipo extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'cliente_id', 'nombre_equipo', 'tipo_equipo', 'marca',
        'accesorios_entregados', 'fecha_recibido', 'fecha_entregado',
        'eliminacion_solicitada',
    ];

    protected $casts = [
        'fecha_recibido' => 'date',
        'fecha_entregado' => 'date',
        'eliminacion_solicitada' => 'boolean',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function mantenimientos()
    {
        return $this->belongsToMany(TipoMantenimiento::class, 'equipo_mantenimiento')
                    ->withPivot('descripcion')
                    ->withTimestamps();
    }

    public function imagenes()
    {
        return $this->hasMany(EquipoImagen::class);
    }
}