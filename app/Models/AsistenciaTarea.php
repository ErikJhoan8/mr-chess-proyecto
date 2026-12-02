<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsistenciaTarea extends Model
{
    protected $table = 'asistencia_tarea';
    protected $primaryKey = 'id_asistencia';
    public $timestamps = false;
    protected $perPage = 20;

    protected $fillable = ['asistencia', 'tarea', 'id_estudiante', 'id_clase'];

    protected $casts = [
        'asistencia' => 'boolean',
        'tarea'      => 'boolean',
    ];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'id_estudiante', 'id_estudiante');
    }

    public function clase()
    {
        return $this->belongsTo(Clase::class, 'id_clase', 'id_clase');
    }
}
