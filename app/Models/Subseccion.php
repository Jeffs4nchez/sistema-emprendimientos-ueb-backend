<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subseccion extends Model
{
    protected $table      = 'subsecciones';
    protected $primaryKey = 'id_subseccion';

    protected $fillable = ['nombre', 'id_seccion'];

    public function seccion()
    {
        return $this->belongsTo(Seccion::class, 'id_seccion', 'id_seccion');
    }

    public function emprendimientos()
    {
        return $this->hasMany(Emprendimiento::class, 'id_subseccion', 'id_subseccion');
    }
}
