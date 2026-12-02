<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    protected $table = 'empleado';
    protected $primaryKey = 'id_empleado';
    public $timestamps = false;
    protected $perPage = 20;

    protected $fillable = ['nombre_completo', 'rol', 'telefono'];

    public function aprendizajes()
    {
        return $this->hasMany(Aprendizaje::class, 'id_empleado', 'id_empleado');
    }

    public function clases()
    {
        return $this->hasMany(Clase::class, 'id_empleado', 'id_empleado');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'id_empleado', 'id_empleado');
    }
}
