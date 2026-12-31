<?php

namespace Tests\Feature;

use App\Livewire\GestionServicios;
use App\Livewire\HistorialVentas;
use App\Livewire\PosVenta;
use App\Models\Servicio;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\CreaDatosDePrueba;
use Tests\TestCase;

class ComisionPorServicioTest extends TestCase
{
    use CreaDatosDePrueba, RefreshDatabase;

    public function test_cada_servicio_paga_su_propio_porcentaje(): void
    {
        $barberia = $this->crearBarberia();
        $barbero  = $this->crearBarbero($barberia, 50);
        $corte    = $this->crearServicio($barberia, 20000);                 // usa el 50% del barbero
        $barba    = $this->crearServicio($barberia, 30000);
        $barba->update(['comision_porcentaje' => 60]);                       // corte con barba: 60%

        Livewire::actingAs($this->crearUsuario($barberia))
            ->test(PosVenta::class)
            ->call('agregarServicio', $corte->id)
            ->call('agregarServicio', $barba->id)
            ->set('barberoId', $barbero->id)
            ->call('cobrar')
            ->assertHasNoErrors();

        $venta = Venta::with('items')->sole();
        $this->assertEquals(10000 + 18000, $venta->comision_barbero);
        $this->assertEquals(50000 - 28000, $venta->ganancia_local);
        $this->assertEquals(50, $venta->items->firstWhere('servicio_id', $corte->id)->comision_porcentaje);
        $this->assertEquals(60, $venta->items->firstWhere('servicio_id', $barba->id)->comision_porcentaje);
    }

    public function test_cambiar_el_porcentaje_no_altera_ventas_pasadas_al_editarlas(): void
    {
        $barberia = $this->crearBarberia();
        $usuario  = $this->crearUsuario($barberia);
        $barbero  = $this->crearBarbero($barberia, 50);
        $barba    = $this->crearServicio($barberia, 30000);
        $barba->update(['comision_porcentaje' => 60]);

        Livewire::actingAs($usuario)->test(PosVenta::class)
            ->call('agregarServicio', $barba->id)
            ->set('barberoId', $barbero->id)
            ->call('cobrar');

        $barba->update(['comision_porcentaje' => 70]);

        $historial = Livewire::actingAs($usuario)
            ->test(HistorialVentas::class)
            ->call('confirmarAccion', Venta::sole()->id, 'editar')
            ->set('motivo', 'Fueron dos servicios')
            ->set('passwordConfirm', 'password')
            ->call('verificarPassword');
        $historial->call('aumentarCantidad', 0)->call('guardarEdicion')->assertHasNoErrors();

        $this->assertEquals(36000, Venta::sole()->comision_barbero); // 60% de 60.000, no 70%
    }

    public function test_se_guarda_el_porcentaje_desde_servicios_y_vacio_usa_el_del_barbero(): void
    {
        $barberia = $this->crearBarberia();

        Livewire::actingAs($this->crearUsuario($barberia))
            ->test(GestionServicios::class)
            ->call('nuevo')
            ->set('nombre', 'Corte con barba')
            ->set('precio', 30000)
            ->set('comision_porcentaje', '60')
            ->call('guardar')
            ->assertHasNoErrors()
            ->call('nuevo')
            ->set('nombre', 'Corte normal')
            ->set('precio', 20000)
            ->set('comision_porcentaje', '')
            ->call('guardar')
            ->assertHasNoErrors()
            ->call('nuevo')
            ->set('nombre', 'Malo')
            ->set('precio', 1000)
            ->set('comision_porcentaje', '150')
            ->call('guardar')
            ->assertHasErrors('comision_porcentaje');

        $this->assertEquals(60, Servicio::where('nombre', 'Corte con barba')->value('comision_porcentaje'));
        $this->assertNull(Servicio::where('nombre', 'Corte normal')->value('comision_porcentaje'));
    }
}
