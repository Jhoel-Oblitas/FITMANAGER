<?php

namespace App\Services;

use App\Models\EvaluacionFisica;
use App\Models\Maquina;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RecomendacionRutinaService
{
    /**
     * Consume el microservicio de IA para generar una rutina o recurre al motor heurístico inteligente.
     *
     * @param EvaluacionFisica $evaluacion
     * @return array
     */
    public function generarRutina(EvaluacionFisica $evaluacion): array
    {
        // 1. Intentar llamar al microservicio si está configurado
        $serviceUrl = config('services.ia_rutinas.url', 'http://microservicio-ia:8000/api/generar-rutina');
        
        try {
            $response = Http::timeout(2)->post($serviceUrl, [
                'peso_kg' => (float)$evaluacion->peso_kg,
                'altura_cm' => (int)$evaluacion->altura_cm,
                'porcentaje_grasa' => (float)($evaluacion->porcentaje_grasa ?? 18.0),
                'meta_corporal' => $evaluacion->meta_corporal,
                'edad' => 25
            ]);

            if ($response->successful() && !empty($response->json('ejercicios'))) {
                return $response->json();
            }
        } catch (\Throwable $e) {
            Log::info('Motor IA externo fuera de línea. Activando motor inteligente interno de FitManager.');
        }

        // 2. Motor Heurístico Inteligente de Respaldo (Siempre fiable y adaptativo)
        return $this->generarRutinaHeuristica($evaluacion);
    }

    /**
     * Generador inteligente adaptativo según la meta corporal y biomecánica disponible en el club.
     */
    protected function generarRutinaHeuristica(EvaluacionFisica $evaluacion): array
    {
        $meta = $evaluacion->meta_corporal;
        $maquinas = Maquina::where('estado', 'Operativa')->get();
        
        $prensa = $maquinas->firstWhere('nombre_maquina', 'Prensa de Piernas 45°') ?? $maquinas->first();
        $caminadora = $maquinas->firstWhere('nombre_maquina', 'Caminadora Proform T7') ?? $maquinas->first();
        $polea = $maquinas->firstWhere('nombre_maquina', 'Polea Alta Dorsales') ?? $maquinas->first();
        $airbike = $maquinas->firstWhere('nombre_maquina', 'Bicicleta Spinning AirBike') ?? $maquinas->first();
        $banco = $maquinas->firstWhere('nombre_maquina', 'Banco Plano Pecho Olímpico') ?? $maquinas->first();

        $defaultMaquinaId = $maquinas->first()?->id_maquina ?? 1;

        switch ($meta) {
            case 'Hipertrofia':
                return [
                    'objetivo' => 'Hipertrofia Muscular Progresiva',
                    'descripcion' => 'Enfoque de sobrecarga progresiva con rangos de tensión mecánica óptimos (8-12 reps).',
                    'ejercicios' => [
                        [
                            'nombre' => 'Press Plano con Barra Olímpica',
                            'series' => 4,
                            'repeticiones' => 10,
                            'descanso_segundos' => 90,
                            'id_maquina' => $banco ? $banco->id_maquina : $defaultMaquinaId
                        ],
                        [
                            'nombre' => 'Jalón al Pecho en Polea Alta',
                            'series' => 4,
                            'repeticiones' => 12,
                            'descanso_segundos' => 75,
                            'id_maquina' => $polea ? $polea->id_maquina : $defaultMaquinaId
                        ],
                        [
                            'nombre' => 'Prensa Inclinada 45° Foco Cuádriceps',
                            'series' => 4,
                            'repeticiones' => 12,
                            'descanso_segundos' => 90,
                            'id_maquina' => $prensa ? $prensa->id_maquina : $defaultMaquinaId
                        ],
                        [
                            'nombre' => 'Remo con Agarre Neutro en Polea',
                            'series' => 3,
                            'repeticiones' => 10,
                            'descanso_segundos' => 60,
                            'id_maquina' => $polea ? $polea->id_maquina : $defaultMaquinaId
                        ],
                        [
                            'nombre' => 'Enfriamiento Cardio HIIT en AirBike',
                            'series' => 1,
                            'repeticiones' => 10,
                            'descanso_segundos' => 45,
                            'id_maquina' => $airbike ? $airbike->id_maquina : $defaultMaquinaId
                        ],
                    ]
                ];

            case 'Pérdida de Peso':
                return [
                    'objetivo' => 'Definición & Pérdida de Grasa (Cardio + Resistencia)',
                    'descripcion' => 'Circuito de alta densidad metabólica para maximizar el gasto calórico basal y VO2 máx.',
                    'ejercicios' => [
                        [
                            'nombre' => 'Intervalos Inclinados en Caminadora Pro',
                            'series' => 1,
                            'repeticiones' => 20,
                            'descanso_segundos' => 30,
                            'id_maquina' => $caminadora ? $caminadora->id_maquina : $defaultMaquinaId
                        ],
                        [
                            'nombre' => 'Prensa de Piernas en Superserie',
                            'series' => 4,
                            'repeticiones' => 18,
                            'descanso_segundos' => 45,
                            'id_maquina' => $prensa ? $prensa->id_maquina : $defaultMaquinaId
                        ],
                        [
                            'nombre' => 'Sprints por Intervalos en AirBike',
                            'series' => 5,
                            'repeticiones' => 1,
                            'descanso_segundos' => 40,
                            'id_maquina' => $airbike ? $airbike->id_maquina : $defaultMaquinaId
                        ],
                        [
                            'nombre' => 'Jalón Dorsal Rango Alto Reps',
                            'series' => 4,
                            'repeticiones' => 15,
                            'descanso_segundos' => 45,
                            'id_maquina' => $polea ? $polea->id_maquina : $defaultMaquinaId
                        ],
                        [
                            'nombre' => 'Press Banca Plano con Pausa Isométrica',
                            'series' => 3,
                            'repeticiones' => 15,
                            'descanso_segundos' => 45,
                            'id_maquina' => $banco ? $banco->id_maquina : $defaultMaquinaId
                        ]
                    ]
                ];

            case 'Resistencia':
                return [
                    'objetivo' => 'Capacidad Aeróbica & Fuerza Funcional',
                    'descripcion' => 'Diseñado para elevar la resistencia cardiovascular y la eficiencia metabólica mitocondrial.',
                    'ejercicios' => [
                        [
                            'nombre' => 'Cardio de Resistencia Continua (T7)',
                            'series' => 1,
                            'repeticiones' => 25,
                            'descanso_segundos' => 60,
                            'id_maquina' => $caminadora ? $caminadora->id_maquina : $defaultMaquinaId
                        ],
                        [
                            'nombre' => 'AirBike Pedaleo Constante Zona 3',
                            'series' => 1,
                            'repeticiones' => 15,
                            'descanso_segundos' => 45,
                            'id_maquina' => $airbike ? $airbike->id_maquina : $defaultMaquinaId
                        ],
                        [
                            'nombre' => 'Prensa de Piernas con Rango Completo',
                            'series' => 4,
                            'repeticiones' => 15,
                            'descanso_segundos' => 60,
                            'id_maquina' => $prensa ? $prensa->id_maquina : $defaultMaquinaId
                        ],
                        [
                            'nombre' => 'Polea Alta Tirón Resistido',
                            'series' => 3,
                            'repeticiones' => 15,
                            'descanso_segundos' => 45,
                            'id_maquina' => $polea ? $polea->id_maquina : $defaultMaquinaId
                        ]
                    ]
                ];

            case 'Mantenimiento':
            default:
                return [
                    'objetivo' => 'Acondicionamiento General & Salud Física',
                    'descripcion' => 'Programa integral de mantenimiento con balance muscular y estimulación cardiovascular.',
                    'ejercicios' => [
                        [
                            'nombre' => 'Calentamiento Dinámico en Caminadora',
                            'series' => 1,
                            'repeticiones' => 10,
                            'descanso_segundos' => 30,
                            'id_maquina' => $caminadora ? $caminadora->id_maquina : $defaultMaquinaId
                        ],
                        [
                            'nombre' => 'Press Banca Plano Clásico',
                            'series' => 3,
                            'repeticiones' => 12,
                            'descanso_segundos' => 60,
                            'id_maquina' => $banco ? $banco->id_maquina : $defaultMaquinaId
                        ],
                        [
                            'nombre' => 'Prensa de Piernas Controlada',
                            'series' => 3,
                            'repeticiones' => 12,
                            'descanso_segundos' => 60,
                            'id_maquina' => $prensa ? $prensa->id_maquina : $defaultMaquinaId
                        ],
                        [
                            'nombre' => 'Jalón al Pecho Polea',
                            'series' => 3,
                            'repeticiones' => 12,
                            'descanso_segundos' => 60,
                            'id_maquina' => $polea ? $polea->id_maquina : $defaultMaquinaId
                        ],
                        [
                            'nombre' => 'Descompresión en AirBike',
                            'series' => 1,
                            'repeticiones' => 8,
                            'descanso_segundos' => 30,
                            'id_maquina' => $airbike ? $airbike->id_maquina : $defaultMaquinaId
                        ]
                    ]
                ];
        }
    }
}
