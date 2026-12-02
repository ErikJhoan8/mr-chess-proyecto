<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $table = 'estudiante';
    protected $primaryKey = 'id_estudiante';
    public $timestamps = false;
    protected $perPage = 20;

    protected $fillable = ['nombre_completo', 'fecha_nacimiento', 'usuario_lichess', 'telefono'];

    protected $casts = [
        'fecha_nacimiento' => 'date',
    ];

    public function aprendizajes()
    {
        return $this->hasMany(Aprendizaje::class, 'id_estudiante', 'id_estudiante');
    }

    public function asistenciaTareas()
    {
        return $this->hasMany(AsistenciaTarea::class, 'id_estudiante', 'id_estudiante');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'id_estudiante', 'id_estudiante');
    }
}
