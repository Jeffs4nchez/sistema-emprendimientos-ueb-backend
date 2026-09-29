<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoNegocio extends Model
{
    protected $table      = 'tipos_negocio';
    protected $primaryKey = 'id_tipo_negocio';

    protected $fillable = ['nombre', 'descripcion'];

    public function emprendimientos()
    {
        return $this->hasMany(Emprendimiento::class, 'id_tipo_negocio', 'id_tipo_negocio');
    }
}
