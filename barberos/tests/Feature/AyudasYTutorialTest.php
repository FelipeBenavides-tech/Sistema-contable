<?php

namespace Tests\Feature;

use App\Livewire\TutorialInicial;
use App\Support\Tutorial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\CreaDatosDePrueba;
use Tests\TestCase;

class AyudasYTutorialTest extends TestCase
{
    use CreaDatosDePrueba, RefreshDatabase;

    public function test_el_tutorial_sale_la_primera_vez_y_no_despues(): void
    {
        $dueno = $this->crearUsuario($this->crearBarberia());
        $this->assertNull($dueno->tutorial_visto_at);

        $this->actingAs($dueno)->get(route('pos'))->assertOk()
            ->assertSee('Bienvenido a Kaixa')
            ->assertSee('abierto: true', false);

        Livewire::actingAs($dueno)->test(TutorialInicial::class)
            ->assertSet('mostrar', true)
            ->call('marcarVisto')
            ->assertSet('mostrar', false);

        $this->assertNotNull($dueno->fresh()->tutorial_visto_at);

        // Al volver a entrar no se abre solo, pero sigue disponible en "Ver tutorial"
        $this->actingAs($dueno->fresh())->get(route('pos'))->assertOk()
            ->assertSee('abierto: false', false)
            ->assertSee('Ver tutorial');
    }

    public function test_el_tutorial_es_de_cada_usuario(): void
    {
        $barberia = $this->crearBarberia('Uno', 'pro');
        $dueno = $this->crearUsuario($barberia);
        $barbero = $this->crearUsuarioBarbero($barberia, $this->crearBarbero($barberia));

        Livewire::actingAs($dueno)->test(TutorialInicial::class)->call('marcarVisto');

        Livewire::actingAs($barbero)->test(TutorialInicial::class)->assertSet('mostrar', true);
    }

    public function test_cada_rol_ve_su_propio_tutorial(): void
    {
        $barberia = $this->crearBarberia('Uno', 'pro');
        $dueno = $this->crearUsuario($barberia);
        $barbero = $this->crearUsuarioBarbero($barberia, $this->crearBarbero($barberia));
        $admin = $this->crearAdmin();

        $titulos = fn($user) => collect(Tutorial::pasos($user))->pluck('titulo')->implode(' | ');

        $this->assertStringContainsString('Caja del día', $titulos($dueno));
        $this->assertStringContainsString('Agenda y reservas en línea', $titulos($dueno));
        $this->assertStringContainsString('Tu agenda', $titulos($barbero));
        $this->assertStringNotContainsString('Caja del día', $titulos($barbero));
        $this->assertStringContainsString('Nuevo negocio', $titulos($admin));

        // Solo agendamiento: sin caja
        $barberia->update(['tipo_negocio' => 'agenda']);
        $this->assertStringNotContainsString('Caja del día', $titulos($dueno->fresh()));
        $this->assertStringContainsString('Agenda de citas', $titulos($dueno->fresh()));

        // Base: se le cuenta qué trae Pro
        $base = $this->crearUsuario($this->crearBarberia('Dos'));
        $this->assertStringContainsString('¿Quieres agenda de citas?', $titulos($base));
    }

    public function test_el_admin_tambien_tiene_tutorial(): void
    {
        $this->actingAs($this->crearAdmin())->get(route('admin.panel'))->assertOk()
            ->assertSee('Tus negocios')->assertSee('Ver tutorial');
    }

    public function test_las_pantallas_tienen_simbolos_de_ayuda(): void
    {
        $dueno = $this->crearUsuario($this->crearBarberia('Uno', 'pro'));

        foreach (['pos', 'ventas', 'clientes', 'cartera', 'membresias', 'inventario', 'gastos', 'reportes', 'servicios', 'barberos', 'agenda', 'mi-barberia', 'mi-plan'] as $ruta) {
            $this->actingAs($dueno)->get(route($ruta))->assertOk()->assertSee('data-ayuda=', false);
        }
    }
}
