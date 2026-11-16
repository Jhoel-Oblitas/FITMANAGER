<?php

namespace Tests\Feature;

use App\Models\Casillero;
use App\Models\Maquina;
use App\Models\Membresia;
use App\Models\Pago;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FitManagerComprehensiveTest extends TestCase
{
    use RefreshDatabase;

    protected Usuario $admin;
    protected Usuario $cliente;
    protected Plan $plan;

    protected function setUp(): void
    {
        parent::setUp();

        $rolAdmin = Role::create(['nombre_rol' => 'ADMIN']);
        $rolCliente = Role::create(['nombre_rol' => 'CLIENTE']);

        $this->plan = Plan::create([
            'nombre_plan' => 'Plan Mensual Pro',
            'duracion_dias' => 30,
            'precio' => 45.00,
            'estado' => 'Activo'
        ]);

        $this->admin = Usuario::create([
            'id_rol' => $rolAdmin->id_rol,
            'ci_nit' => '10000001',
            'nombre' => 'Admin',
            'apellido' => 'Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'telefono' => '70000000',
            'estado' => 'Activo'
        ]);

        $this->cliente = Usuario::create([
            'id_rol' => $rolCliente->id_rol,
            'ci_nit' => '20000001',
            'nombre' => 'Cliente',
            'apellido' => 'Test',
            'email' => 'cliente@test.com',
            'password' => Hash::make('password123'),
            'telefono' => '70000001',
            'estado' => 'Activo'
        ]);

        Maquina::create([
            'nombre_maquina' => 'Prensa de Piernas 45°',
            'zona_gimnasio' => 'Musculación',
            'tiempo_maximo_uso_min' => 20,
            'estado' => 'Operativa'
        ]);
    }

    public function test_user_can_login_and_redirect_to_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'password123'
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_reception_dashboard_loads_for_admin(): void
    {
        $response = $this->actingAs($this->admin)->get('/recepcion/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Panel de Control');
    }

    public function test_client_dashboard_loads_for_client(): void
    {
        Membresia::create([
            'id_usuario' => $this->cliente->id_usuario,
            'id_plan' => $this->plan->id_plan,
            'fecha_inicio' => now()->toDateString(),
            'fecha_fin' => now()->addDays(30)->toDateString(),
            'estado_membresia' => 'Vigente'
        ]);

        $response = $this->actingAs($this->cliente)->get('/cliente/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Pase QR de Acceso Seguro');
    }

    public function test_casilleros_assignment_and_release(): void
    {
        $casillero = Casillero::create([
            'numero' => '01',
            'estado' => 'Disponible'
        ]);

        // Asignar
        $response = $this->actingAs($this->admin)->post("/casilleros/{$casillero->id_casillero}/asignar", [
            'id_usuario' => $this->cliente->id_usuario
        ]);
        $response->assertSessionHas('success');

        $this->assertEquals('Ocupado', $casillero->fresh()->estado);

        // Liberar
        $responseLiberar = $this->actingAs($this->admin)->post("/casilleros/{$casillero->id_casillero}/liberar");
        $responseLiberar->assertSessionHas('success');

        $this->assertEquals('Disponible', $casillero->fresh()->estado);
    }

    public function test_routine_generation_works_reliably(): void
    {
        $response = $this->actingAs($this->admin)->post('/rutinas', [
            'id_cliente' => $this->cliente->id_usuario,
            'meta_corporal' => 'Hipertrofia'
        ]);

        $response->assertRedirect('/rutinas');
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('rutinas', [
            'id_cliente' => $this->cliente->id_usuario
        ]);
    }

    public function test_membership_creation_with_automated_payment(): void
    {
        $response = $this->actingAs($this->admin)->post('/membresias', [
            'id_usuario' => $this->cliente->id_usuario,
            'id_plan' => $this->plan->id_plan,
            'fecha_inicio' => now()->toDateString(),
            'registrar_pago' => 1,
            'metodo_pago' => 'Efectivo',
        ]);

        $response->assertRedirect('/membresias');
        $this->assertDatabaseHas('membresias', [
            'id_usuario' => $this->cliente->id_usuario,
            'id_plan' => $this->plan->id_plan,
            'estado_membresia' => 'Vigente',
        ]);

        $this->assertDatabaseHas('pagos', [
            'monto' => 45.00,
            'metodo_pago' => 'Efectivo',
        ]);
    }

    public function test_machine_maintenance_toggle(): void
    {
        $maquina = Maquina::first();
        $response = $this->actingAs($this->admin)->post("/maquinas/{$maquina->id_maquina}/cambiar-estado");
        $response->assertRedirect('/maquinas');
        $this->assertEquals('En Mantenimiento', $maquina->fresh()->estado);

        $this->assertDatabaseHas('historial_mantenimientos', [
            'id_maquina' => $maquina->id_maquina,
        ]);
    }
}
