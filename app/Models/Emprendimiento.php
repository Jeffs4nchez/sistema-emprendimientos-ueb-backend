<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emprendimiento extends Model
{
    protected $table      = 'emprendimientos';
    protected $primaryKey = 'id_emprendimiento';

    protected $fillable = ['nombre', 'biografia', 'activo', 'id_parroquia', 'id_subseccion'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }

    public function parroquia()
    {
        return $this->belongsTo(Parroquia::class, 'id_parroquia', 'id_parroquia');
    }

    public function subseccion()
    {
        return $this->belongsTo(Subseccion::class, 'id_subseccion', 'id_subseccion');
    }

    public function imagenes()
    {
        return $this->hasMany(EmprendimientoImagen::class, 'id_emprendimiento', 'id_emprendimiento');
    }

    public function sucursales()
    {
        return $this->hasMany(Sucursal::class, 'id_emprendimiento', 'id_emprendimiento');
    }

    public function anuncios()
    {
        return $this->hasMany(Anuncio::class, 'id_emprendimiento', 'id_emprendimiento');
    }
}
