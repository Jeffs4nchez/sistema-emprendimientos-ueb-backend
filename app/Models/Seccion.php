<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seccion extends Model
{
    protected $table      = 'secciones';
    protected $primaryKey = 'id_seccion';

    protected $fillable = ['nombre'];

    public function subsecciones()
    {
        return $this->hasMany(Subseccion::class, 'id_seccion', 'id_seccion');
    }
}
