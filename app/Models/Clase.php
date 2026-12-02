<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clase extends Model
{
    protected $table = 'clase';
    protected $primaryKey = 'id_clase';
    public $timestamps = false;
    protected $perPage = 20;

    protected $fillable = ['numero_clase', 'fecha_clase', 'hora_inicio', 'hora_fin', 'tema_clase', 'reposicion', 'id_empleado'];

    protected $casts = [
        'fecha_clase' => 'date',
        'reposicion'  => 'boolean',
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'id_empleado', 'id_empleado');
    }

    public function asistenciaTareas()
    {
        return $this->hasMany(AsistenciaTarea::class, 'id_clase', 'id_clase');
    }
}
