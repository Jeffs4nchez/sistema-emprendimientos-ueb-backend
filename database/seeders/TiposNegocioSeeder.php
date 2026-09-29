<?php

namespace Database\Seeders;

use App\Models\TipoNegocio;
use Illuminate\Database\Seeder;

class TiposNegocioSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            'Familiar'        => 'Negocio administrado por miembros de una familia',
            'Individual'      => 'Propietario individual',
            'Asociativo'      => 'Asociación de productores',
            'Cooperativo'     => 'Cooperativa',
            'Microempresa'    => 'Unidad económica de pequeña escala',
            'Pequeña empresa' => 'Empresa formal',
            'Comunitario'     => 'Emprendimiento comunitario',
        ];

        foreach ($tipos as $nombre => $descripcion) {
            TipoNegocio::updateOrCreate(['nombre' => $nombre], ['descripcion' => $descripcion]);
        }
    }
}
