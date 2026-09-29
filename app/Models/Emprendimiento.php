<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emprendimiento extends Model
{
    const CREATED_AT = 'fecha_registro';
    const UPDATED_AT = 'fecha_actualizacion';

    protected $table      = 'emprendimientos';
    protected $primaryKey = 'id_emprendimiento';

    protected $fillable = [
        'id_usuario', 'id_propietario', 'id_parroquia', 'id_actividad', 'id_tipo_negocio',
        'nombre_emprendimiento', 'descripcion', 'fecha_inicio', 'personeria_juridica',
        'es_formal', 'tiene_ruc', 'num_trabajadores', 'celular', 'direccion', 'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date:Y-m-d',
            'es_formal'    => 'boolean',
            'tiene_ruc'    => 'boolean',
            'estado'       => 'boolean',
        ];
    }

    /** Administrador que registró el emprendimiento. */
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    public function propietario()
    {
        return $this->belongsTo(Propietario::class, 'id_propietario', 'id_propietario');
    }

    public function parroquia()
    {
        return $this->belongsTo(Parroquia::class, 'id_parroquia', 'id_parroquia');
    }

    public function actividad()
    {
        return $this->belongsTo(ActividadEconomica::class, 'id_actividad', 'id_actividad');
    }

    public function tipoNegocio()
    {
        return $this->belongsTo(TipoNegocio::class, 'id_tipo_negocio', 'id_tipo_negocio');
    }

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'emprendimiento_productos', 'id_emprendimiento', 'id_producto')
            ->withPivot('es_principal');
    }

    public function imagenes()
    {
        return $this->hasMany(EmprendimientoImagen::class, 'id_emprendimiento', 'id_emprendimiento')->orderBy('orden');
    }

    public function ubicaciones()
    {
        return $this->hasMany(Ubicacion::class, 'id_emprendimiento', 'id_emprendimiento');
    }

    public function anuncios()
    {
        return $this->hasMany(Anuncio::class, 'id_emprendimiento', 'id_emprendimiento');
    }

    /** Relaciones usadas por las rutas anidadas con scopeBindings(). */
    protected function childRouteBindingRelationshipName($childType)
    {
        return ['imagen' => 'imagenes', 'ubicacion' => 'ubicaciones'][$childType]
            ?? parent::childRouteBindingRelationshipName($childType);
    }
}
