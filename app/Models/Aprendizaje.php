<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aprendizaje extends Model
{
    protected $table = 'aprendizaje';
    protected $primaryKey = 'id_aprendizaje';
    public $timestamps = false;
    protected $perPage = 20;

    protected $fillable = ['modulo', 'temas', 'id_estudiante', 'id_empleado'];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'id_estudiante', 'id_estudiante');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'id_empleado', 'id_empleado');
    }
}
