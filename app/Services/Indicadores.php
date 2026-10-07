<?php

namespace App\Services;

use App\Models\ActividadEconomica;
use App\Models\Canton;
use App\Models\Emprendimiento;
use App\Models\Parroquia;
use Illuminate\Support\Collection;

/**
 * Indicadores del documento del grupo de investigación:
 * territoriales, económicos y sociales. Se calculan en memoria:
 * el volumen esperado (cientos de emprendimientos) no lo justifica en SQL.
 */
class Indicadores
{
    /** Rangos de trabajadores según la clasificación de empresas del Ecuador. */
    private const RANGOS_TRABAJADORES = [
        [0, 9, '1 a 9 (microempresa)'],
        [10, 49, '10 a 49 (pequeña)'],
        [50, 199, '50 a 199 (mediana)'],
        [200, PHP_INT_MAX, '200 o más (grande)'],
    ];

    private const GENEROS = ['masculino' => 'Masculino', 'femenino' => 'Femenino', 'otro' => 'Otro'];

    public function calcular(?int $idCanton = null, bool $incluirInactivos = false): array
    {
        $emprendimientos = Emprendimiento::with(['parroquia.canton', 'propietario'])
            ->when($idCanton, fn ($q) => $q->whereHas('parroquia', fn ($p) => $p->where('id_canton', $idCanton)))
            ->when(! $incluirInactivos, fn ($q) => $q->where('estado', true))
            ->orderBy('nombre_emprendimiento')
            ->get();

        $total = $emprendimientos->count();

        return [
            'generado' => now('America/Guayaquil')->format('d/m/Y H:i'),
            'filtros'  => [
                'canton'            => $idCanton ? Canton::find($idCanton)?->nombre : null,
                'incluir_inactivos' => $incluirInactivos,
            ],
            'total' => $total,

            'territoriales' => [
                'por_parroquia' => $this->porParroquia($emprendimientos, $idCanton),
                'urbano_rural'  => $this->distribucion($total, $emprendimientos->countBy(
                    fn ($e) => $e->parroquia?->tipo === 'urbana' ? 'Urbana' : 'Rural'
                ), ['Urbana', 'Rural']),
            ],

            'economicos' => [
                'por_ciiu'         => $this->porCiiu($emprendimientos),
                'por_forma_organizacion' => $this->distribucion($total, $emprendimientos->countBy(
                    fn ($e) => $e->forma_organizacion ?? 'Sin dato'
                ), [...Emprendimiento::FORMAS_ORGANIZACION, 'Sin dato']),
                'trabajadores'     => $this->trabajadores($emprendimientos),
                'por_tipo_produccion' => $this->distribucion($total, $emprendimientos->countBy(
                    fn ($e) => $e->tipo_produccion ?? 'Sin dato'
                ), [...Emprendimiento::TIPOS_PRODUCCION, 'Sin dato']),
                'por_canal'        => $this->distribucion($total, $emprendimientos->countBy(
                    fn ($e) => $e->canal_comercializacion ?? 'Sin dato'
                ), [...Emprendimiento::CANALES_COMERCIALIZACION, 'Sin dato']),
            ],

            'sociales' => [
                'genero'       => $this->distribucion($total, $emprendimientos->countBy(
                    fn ($e) => self::GENEROS[$e->propietario?->genero ?? ''] ?? 'Sin dato'
                ), [...array_values(self::GENEROS), 'Sin dato']),
                // Según la forma de organización.
                'familiares'   => $this->listaPorTipo($emprendimientos, 'familiar', $total),
                'comunitarios' => $this->listaPorTipo($emprendimientos, 'comunitario', $total),
            ],
        ];
    }

    /**
     * [{etiqueta, total, porcentaje}] en el orden dado; las categorías fuera
     * del orden (p. ej. una opción que ya no está en la lista) van al final.
     */
    private function distribucion(int $total, Collection $conteo, array $orden): array
    {
        $etiquetas = collect($orden)->merge($conteo->keys())->unique();

        return $etiquetas
            ->map(fn ($etiqueta) => [
                'etiqueta'   => $etiqueta,
                'total'      => $conteo[$etiqueta] ?? 0,
                'porcentaje' => $this->porcentaje($conteo[$etiqueta] ?? 0, $total),
            ])
            // "Sin dato" solo aparece si hay alguno
            ->reject(fn ($fila) => $fila['etiqueta'] === 'Sin dato' && $fila['total'] === 0)
            ->values()
            ->all();
    }

    /** Todas las parroquias (incluso sin registros), de mayor a menor. */
    private function porParroquia(Collection $emprendimientos, ?int $idCanton): array
    {
        $conteo = $emprendimientos->countBy('id_parroquia');
        $total  = $emprendimientos->count();

        return Parroquia::with('canton')
            ->when($idCanton, fn ($q) => $q->where('id_canton', $idCanton))
            ->get()
            ->map(fn ($p) => [
                'canton'     => $p->canton?->nombre,
                'parroquia'  => $p->nombre,
                'tipo'       => ucfirst($p->tipo),
                'total'      => $conteo[$p->id_parroquia] ?? 0,
                'porcentaje' => $this->porcentaje($conteo[$p->id_parroquia] ?? 0, $total),
            ])
            ->sortBy([['total', 'desc'], ['canton', 'asc'], ['parroquia', 'asc']])
            ->values()
            ->all();
    }

    /** Agrupa por división CIIU (una clase o grupo se suma a su división). */
    private function porCiiu(Collection $emprendimientos): array
    {
        $actividades = ActividadEconomica::all()->keyBy('id_actividad');
        $total       = $emprendimientos->count();

        $division = function (?int $id) use ($actividades) {
            $actual = $id ? $actividades->get($id) : null;
            while ($actual && ! in_array($actual->nivel, ['division', 'seccion'])) {
                $actual = $actual->id_padre ? $actividades->get($actual->id_padre) : null;
            }

            return $actual;
        };

        return $emprendimientos
            ->groupBy(fn ($e) => $division($e->id_actividad)?->id_actividad ?? 0)
            ->map(function ($grupo, $idDivision) use ($actividades, $total) {
                $d = $actividades[$idDivision] ?? null;

                return [
                    'codigo'     => $d?->codigo_ciiu ?? '—',
                    'etiqueta'   => $d?->nombre ?? 'Sin clasificar',
                    'total'      => $grupo->count(),
                    'porcentaje' => $this->porcentaje($grupo->count(), $total),
                ];
            })
            ->sortBy([['total', 'desc'], ['codigo', 'asc']])
            ->values()
            ->all();
    }

    private function trabajadores(Collection $emprendimientos): array
    {
        $conDato = $emprendimientos->whereNotNull('num_trabajadores');
        $suma    = $conDato->sum('num_trabajadores');

        $rangos = collect(self::RANGOS_TRABAJADORES)->map(function ($r) use ($conDato) {
            [$min, $max, $etiqueta] = $r;
            $grupo = $conDato->filter(fn ($e) => $e->num_trabajadores >= $min && $e->num_trabajadores <= $max);

            return ['etiqueta' => $etiqueta, 'total' => $grupo->count(), 'trabajadores' => $grupo->sum('num_trabajadores')];
        });

        $sinDato = $emprendimientos->count() - $conDato->count();
        if ($sinDato) {
            $rangos->push(['etiqueta' => 'Sin dato', 'total' => $sinDato, 'trabajadores' => null]);
        }

        return [
            'total_trabajadores' => $suma,
            'promedio'           => $conDato->count() ? round($suma / $conDato->count(), 1) : 0,
            'con_dato'           => $conDato->count(),
            'rangos'             => $rangos->map(fn ($r) => [
                ...$r, 'porcentaje' => $this->porcentaje($r['total'], $emprendimientos->count()),
            ])->all(),
        ];
    }

    private function listaPorTipo(Collection $emprendimientos, string $tipo, int $total): array
    {
        $lista = $emprendimientos->filter(fn ($e) => mb_strtolower($e->forma_organizacion ?? '') === $tipo);

        return [
            'total'      => $lista->count(),
            'porcentaje' => $this->porcentaje($lista->count(), $total),
            'lista'      => $lista->map(fn ($e) => [
                'nombre'    => $e->nombre_emprendimiento,
                'parroquia' => $e->parroquia?->nombre,
                'canton'    => $e->parroquia?->canton?->nombre,
            ])->values()->all(),
        ];
    }

    private function porcentaje(int $parte, int $total): float
    {
        return $total ? round($parte * 100 / $total, 1) : 0;
    }
}
