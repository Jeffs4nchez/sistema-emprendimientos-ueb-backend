<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anuncio extends Model
{
    protected $table      = 'anuncios';
    protected $primaryKey = 'id_anuncio';

    protected $fillable = ['contenido', 'id_emprendimiento'];

    public function emprendimiento()
    {
        return $this->belongsTo(Emprendimiento::class, 'id_emprendimiento', 'id_emprendimiento');
    }

    public function imagenes()
    {
        return $this->hasMany(AnuncioImagen::class, 'id_anuncio', 'id_anuncio');
    }

    public function likes()
    {
        return $this->hasMany(AnuncioLike::class, 'id_anuncio', 'id_anuncio');
    }

    public function comentarios()
    {
        return $this->hasMany(Comentario::class, 'id_anuncio', 'id_anuncio')->whereNull('id_comentario_padre');
    }
}
