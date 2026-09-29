<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Canton extends Model
{
    protected $table      = 'cantones';
    protected $primaryKey = 'id_canton';

    protected $fillable = ['nombre'];

    public function parroquias()
    {
        return $this->hasMany(Parroquia::class, 'id_canton', 'id_canton');
    }
}
