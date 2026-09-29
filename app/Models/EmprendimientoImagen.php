<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmprendimientoImagen extends Model
{
    protected $table      = 'emprendimiento_imagenes';
    protected $primaryKey = 'id_imagen';

    protected $fillable = ['ruta', 'orden', 'id_emprendimiento'];

    public function emprendimiento()
    {
        return $this->belongsTo(Emprendimiento::class, 'id_emprendimiento', 'id_emprendimiento');
    }
}
