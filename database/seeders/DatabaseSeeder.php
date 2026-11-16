<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\Usuario;
use App\Models\Plan;
use App\Models\Membresia;
use App\Models\Casillero;
use App\Models\Maquina;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $rolAdmin = Role::firstOrCreate(['nombre_rol' => 'ADMIN']);
        $rolRecepcion = Role::firstOrCreate(['nombre_rol' => 'RECEPCION']);
        $rolEntrenador = Role::firstOrCreate(['nombre_rol' => 'ENTRENADOR']);
        $rolCliente = Role::firstOrCreate(['nombre_rol' => 'CLIENTE']);

        // 2. Planes
        $planMensual = Plan::firstOrCreate(['nombre_plan' => 'Plan Mensual VIP'], [
            'duracion_dias' => 30,
            'precio' => 35.00,
            'estado' => 'Activo',
        ]);

        $planTrimestral = Plan::firstOrCreate(['nombre_plan' => 'Plan Trimestral Pro'], [
            'duracion_dias' => 90,
            'precio' => 90.00,
            'estado' => 'Activo',
        ]);

        $planAnual = Plan::firstOrCreate(['nombre_plan' => 'Plan Anual Black'], [
            'duracion_dias' => 365,
            'precio' => 300.00,
            'estado' => 'Activo',
        ]);

        // 3. Usuarios de Prueba
        $admin = Usuario::firstOrCreate(['email' => 'admin@fitmanager.com'], [
            'id_rol' => $rolAdmin->id_rol,
            'ci_nit' => '10000001',
            'nombre' => 'Administrador',
            'apellido' => 'FitManager',
            'telefono' => '+591 70000001',
            'codigo_qr_token' => 'QR-ADM-001',
            'password' => Hash::make('admin123'),
            'estado' => 'Activo',
        ]);

        $recepcionista = Usuario::firstOrCreate(['email' => 'recepcion@fitmanager.com'], [
            'id_rol' => $rolRecepcion->id_rol,
            'ci_nit' => '10000002',
            'nombre' => 'Carlos',
            'apellido' => 'Recepción',
            'telefono' => '+591 70000002',
            'codigo_qr_token' => 'QR-REC-001',
            'password' => Hash::make('recepcion123'),
            'estado' => 'Activo',
        ]);

        $entrenador = Usuario::firstOrCreate(['email' => 'entrenador@fitmanager.com'], [
            'id_rol' => $rolEntrenador->id_rol,
            'ci_nit' => '10000003',
            'nombre' => 'Marco',
            'apellido' => 'Trainer',
            'telefono' => '+591 70000003',
            'codigo_qr_token' => 'QR-TRAIN-001',
            'password' => Hash::make('trainer123'),
            'estado' => 'Activo',
        ]);

        $cliente = Usuario::firstOrCreate(['email' => 'cliente@fitmanager.com'], [
            'id_rol' => $rolCliente->id_rol,
            'ci_nit' => '10000004',
            'nombre' => 'Jhoel',
            'apellido' => 'Atleta',
            'telefono' => '+591 70000004',
            'codigo_qr_token' => 'QR-CLI-001',
            'password' => Hash::make('cliente123'),
            'estado' => 'Activo',
        ]);

        // 4. Membresía para el cliente
        Membresia::firstOrCreate(['id_usuario' => $cliente->id_usuario], [
            'id_plan' => $planMensual->id_plan,
            'fecha_inicio' => Carbon::now()->subDays(5)->toDateString(),
            'fecha_fin' => Carbon::now()->addDays(25)->toDateString(),
            'estado_membresia' => 'Vigente',
        ]);

        // 5. Casilleros (1 a 12)
        for ($i = 1; $i <= 12; $i++) {
            Casillero::firstOrCreate(['numero' => str_pad($i, 2, '0', STR_PAD_LEFT)], [
                'estado' => 'Disponible',
            ]);
        }

        // 6. Máquinas
        $maquinas = [
            ['nombre_maquina' => 'Prensa de Piernas 45°', 'zona_gimnasio' => 'Musculación', 'tiempo_maximo_uso_min' => 20, 'estado' => 'Operativa'],
            ['nombre_maquina' => 'Caminadora Proform T7', 'zona_gimnasio' => 'Cardio', 'tiempo_maximo_uso_min' => 30, 'estado' => 'Operativa'],
            ['nombre_maquina' => 'Polea Alta Dorsales', 'zona_gimnasio' => 'Musculación', 'tiempo_maximo_uso_min' => 15, 'estado' => 'Operativa'],
            ['nombre_maquina' => 'Bicicleta Spinning AirBike', 'zona_gimnasio' => 'Cardio', 'tiempo_maximo_uso_min' => 25, 'estado' => 'Operativa'],
            ['nombre_maquina' => 'Banco Plano Pecho Olímpico', 'zona_gimnasio' => 'Pesas Libres', 'tiempo_maximo_uso_min' => 20, 'estado' => 'Operativa'],
        ];

        foreach ($maquinas as $maq) {
            Maquina::firstOrCreate(['nombre_maquina' => $maq['nombre_maquina']], $maq);
        }
    }
}
