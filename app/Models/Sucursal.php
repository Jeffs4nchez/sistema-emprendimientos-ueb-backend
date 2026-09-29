<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sucursal extends Model
{
    protected $table      = 'sucursales';
    protected $primaryKey = 'id_sucursal';

    protected $fillable = ['nombre', 'direccion', 'latitud', 'longitud', 'id_emprendimiento'];

    public function emprendimiento()
    {
        return $this->belongsTo(Emprendimiento::class, 'id_emprendimiento', 'id_emprendimiento');
    }
}
