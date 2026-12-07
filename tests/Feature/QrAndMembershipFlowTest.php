<?php

namespace Tests\Feature;

use App\Http\Controllers\Auth\AccesoQRController;
use App\Models\Asistencia;
use App\Models\Membresia;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class QrAndMembershipFlowTest extends TestCase
{
    use RefreshDatabase;

    protected Usuario $admin;

    protected Usuario $cliente;

    protected Plan $planMensual;

    protected Plan $planTrimestral;

    protected function setUp(): void
    {
        parent::setUp();

        $rolAdmin = Role::create(['nombre_rol' => 'ADMIN']);
        $rolCliente = Role::create(['nombre_rol' => 'CLIENTE']);

        $this->planMensual = Plan::create([
            'nombre_plan' => 'Plan Mensual VIP',
            'duracion_dias' => 30,
            'precio' => 35.00,
            'estado' => 'Activo',
        ]);

        $this->planTrimestral = Plan::create([
            'nombre_plan' => 'Plan Trimestral Pro',
            'duracion_dias' => 90,
            'precio' => 90.00,
            'estado' => 'Activo',
        ]);

        $this->admin = Usuario::create([
            'id_rol' => $rolAdmin->id_rol,
            'ci_nit' => '10000001',
            'nombre' => 'Admin',
            'apellido' => 'Studio',
            'email' => 'admin@fitmanager.test',
            'password' => Hash::make('secret123'),
            'telefono' => '70000001',
            'estado' => 'Activo',
        ]);

        $this->cliente = Usuario::create([
            'id_rol' => $rolCliente->id_rol,
            'ci_nit' => '20000099',
            'nombre' => 'Lucia',
            'apellido' => 'Atleta',
            'email' => 'lucia@fitmanager.test',
            'password' => Hash::make('secret123'),
            'telefono' => '70000099',
            'estado' => 'Activo',
        ]);
    }

    public function test_expired_membership_is_auto_marked_vencida_and_blocks_qr(): void
    {
        $membresia = Membresia::create([
            'id_usuario' => $this->cliente->id_usuario,
            'id_plan' => $this->planMensual->id_plan,
            'fecha_inicio' => Carbon::today()->subDays(40)->toDateString(),
            'fecha_fin' => Carbon::today()->subDays(5)->toDateString(),
            'estado_membresia' => 'Vigente',
        ]);

        $response = $this->actingAs($this->cliente)->getJson('/generar-qr');

        $response->assertStatus(403);
        $this->assertEquals('Vencida', $membresia->fresh()->estado_membresia);
    }

    public function test_qr_generation_and_reception_validation_toggles_entry_and_exit(): void
    {
        Membresia::create([
            'id_usuario' => $this->cliente->id_usuario,
            'id_plan' => $this->planMensual->id_plan,
            'fecha_inicio' => Carbon::today()->toDateString(),
            'fecha_fin' => Carbon::today()->addDays(25)->toDateString(),
            'estado_membresia' => 'Vigente',
        ]);

        // 1. Cliente genera QR
        $qrResp = $this->actingAs($this->cliente)->getJson('/generar-qr');
        $qrResp->assertOk()
            ->assertJsonStructure(['token', 'codigo_corto', 'accion_sugerida', 'plan', 'dias_restantes']);

        $token = $qrResp->json('token');

        // 2. Recepción valida QR -> Entrada
        $valEntrada = $this->actingAs($this->admin)->postJson('/validar-qr', ['token' => $token]);
        $valEntrada->assertOk()->assertJson(['success' => true, 'accion' => 'entrada']);
        $this->assertNull($this->cliente->fresh()->codigo_qr_token);
        $this->assertEquals(1, Asistencia::where('id_usuario', $this->cliente->id_usuario)->whereNull('fecha_hora_salida')->count());

        // 3. Cliente genera nuevo QR y recepción valida -> Salida
        $qrResp2 = $this->actingAs($this->cliente)->getJson('/generar-qr');
        $qrResp2->assertOk()->assertJson(['accion_sugerida' => 'salida']);

        $valSalida = $this->actingAs($this->admin)->postJson('/validar-qr', ['token' => $qrResp2->json('token')]);
        $valSalida->assertOk()->assertJson(['success' => true, 'accion' => 'salida']);
        $this->assertEquals(0, Asistencia::where('id_usuario', $this->cliente->id_usuario)->whereNull('fecha_hora_salida')->count());
    }

    public function test_mobile_self_checkin_and_checkout_from_phone(): void
    {
        // Sin membresía -> bloqueado
        $bloqueado = $this->actingAs($this->cliente)->postJson('/cliente/asistencia/marcar');
        $bloqueado->assertStatus(403);

        // Activar membresía
        Membresia::create([
            'id_usuario' => $this->cliente->id_usuario,
            'id_plan' => $this->planMensual->id_plan,
            'fecha_inicio' => Carbon::today()->toDateString(),
            'fecha_fin' => Carbon::today()->addDays(30)->toDateString(),
            'estado_membresia' => 'Vigente',
        ]);

        // Marcar entrada desde teléfono
        $entrada = $this->actingAs($this->cliente)->postJson('/cliente/asistencia/marcar');
        $entrada->assertOk()->assertJson(['success' => true, 'accion' => 'entrada', 'en_sala' => true]);

        // Marcar salida desde teléfono
        $salida = $this->actingAs($this->cliente)->postJson('/cliente/asistencia/marcar');
        $salida->assertOk()->assertJson(['success' => true, 'accion' => 'salida', 'en_sala' => false]);
    }

    public function test_door_qr_url_checks_in_authenticated_athlete(): void
    {
        Membresia::create([
            'id_usuario' => $this->cliente->id_usuario,
            'id_plan' => $this->planMensual->id_plan,
            'fecha_inicio' => Carbon::today()->toDateString(),
            'fecha_fin' => Carbon::today()->addDays(15)->toDateString(),
            'estado_membresia' => 'Vigente',
        ]);

        $codigo = AccesoQRController::generarCodigoPuertaDiario();

        $resp = $this->actingAs($this->cliente)->get('/acceso-qr/puerta?code='.$codigo);
        $resp->assertRedirect(route('cliente.dashboard'));
        $resp->assertSessionHas('success');

        $this->assertDatabaseHas('asistencias', [
            'id_usuario' => $this->cliente->id_usuario,
            'fecha_hora_salida' => null,
        ]);
    }

    public function test_client_self_service_membership_renewal_and_plan_upgrade(): void
    {
        // Activar plan mensual desde el móvil
        $resp1 = $this->actingAs($this->cliente)->postJson('/cliente/membresia/contratar', [
            'id_plan' => $this->planMensual->id_plan,
            'metodo_pago' => 'QR',
        ]);
        $resp1->assertOk()->assertJson(['success' => true, 'dias_restantes' => 30]);

        $this->assertDatabaseHas('pagos', [
            'monto' => 35.00,
            'metodo_pago' => 'QR',
        ]);

        // Renovar mismo plan extiende +30 días (total 60 días restantes)
        $resp2 = $this->actingAs($this->cliente)->postJson('/cliente/membresia/contratar', [
            'id_plan' => $this->planMensual->id_plan,
            'metodo_pago' => 'Transferencia',
        ]);
        $resp2->assertOk()->assertJson(['success' => true, 'dias_restantes' => 60]);

        // Cambiar a plan trimestral reemplaza el vigente anterior
        $resp3 = $this->actingAs($this->cliente)->postJson('/cliente/membresia/contratar', [
            'id_plan' => $this->planTrimestral->id_plan,
            'metodo_pago' => 'QR',
        ]);
        $resp3->assertOk()->assertJson(['success' => true, 'dias_restantes' => 90]);
        $this->assertEquals(1, Membresia::where('id_usuario', $this->cliente->id_usuario)->where('estado_membresia', 'Vigente')->count());
    }

    public function test_public_qr_payment_normalizes_postgres_enum_and_activates_membership(): void
    {
        $resp = $this->actingAs($this->cliente)->postJson('/pago-qr', [
            'monto' => 35.00,
            'metodo' => 'QR Simple',
            'nombre_titular' => 'Lucia Atleta',
            'id_plan' => $this->planMensual->id_plan,
        ]);

        $resp->assertOk()->assertJson([
            'status' => 'success',
            'metodo_registrado' => 'QR',
        ]);

        $this->assertDatabaseHas('pagos', [
            'monto' => 35.00,
            'metodo_pago' => 'QR',
        ]);

        $this->assertDatabaseHas('membresias', [
            'id_usuario' => $this->cliente->id_usuario,
            'id_plan' => $this->planMensual->id_plan,
            'estado_membresia' => 'Vigente',
        ]);
    }

    public function test_reception_can_renew_membership_in_one_click(): void
    {
        $membresia = Membresia::create([
            'id_usuario' => $this->cliente->id_usuario,
            'id_plan' => $this->planMensual->id_plan,
            'fecha_inicio' => Carbon::today()->subDays(35)->toDateString(),
            'fecha_fin' => Carbon::today()->subDays(5)->toDateString(),
            'estado_membresia' => 'Vencida',
        ]);

        $resp = $this->actingAs($this->admin)->post("/membresias/{$membresia->id_membresia}/renovar", [
            'metodo_pago' => 'Efectivo',
        ]);

        $resp->assertRedirect(route('membresias.index'));
        $membresia->refresh();
        $this->assertEquals('Vigente', $membresia->estado_membresia);
        $this->assertEquals(Carbon::today()->addDays(30)->toDateString(), $membresia->fecha_fin->toDateString());
    }
}
