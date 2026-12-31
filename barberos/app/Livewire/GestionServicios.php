<?php

namespace App\Livewire;

use App\Models\Servicio;
use Livewire\Component;

class GestionServicios extends Component
{
    public string $nombre = '';
    public float $precio = 0;
    // Vacío = se usa la comisión general del barbero
    public $comision_porcentaje = null;
    public int $duracion_minutos = 30;
    public string $categoria = 'servicio';
    public ?int $editandoId = null;
    public bool $mostrarForm = false;

    private function barberiaId(): int
    {
        return auth()->user()->barberia_id ?? 0;
    }

    public function nuevo(): void
    {
        $this->resetErrorBag();
        $this->aviso = '';
        $this->reset(['nombre', 'precio', 'comision_porcentaje', 'categoria', 'duracion_minutos', 'editandoId']);
        $this->categoria = 'servicio';
        $this->mostrarForm = true;
    }

    public function editar(int $id): void
    {
        $this->resetErrorBag();
        $this->aviso = '';
        $servicio = Servicio::where('barberia_id', $this->barberiaId())->findOrFail($id);
        $this->editandoId  = $id;
        $this->nombre      = $servicio->nombre;
        $this->precio      = $servicio->precio;
        $this->comision_porcentaje = $servicio->comision_porcentaje;
        $this->categoria   = $servicio->categoria;
        $this->duracion_minutos = (int) ($servicio->duracion_minutos ?: 30);
        $this->mostrarForm = true;
    }

    public function guardar(): void
    {
        if ($this->comision_porcentaje === '' || $this->categoria === 'producto') {
            $this->comision_porcentaje = null;
        }

        $this->validate([
            'nombre'    => 'required|min:2',
            'precio'    => 'required|numeric|min:0|max:99999999',
            'comision_porcentaje' => 'nullable|numeric|min:0|max:100',
            'categoria' => 'required|in:servicio,producto',
            'duracion_minutos' => 'required|integer|min:5|max:600',
        ], [], ['duracion_minutos' => 'duración', 'comision_porcentaje' => 'comisión']);

        if ($this->editandoId) {
            Servicio::where('barberia_id', $this->barberiaId())
                ->findOrFail($this->editandoId)
                ->update([
                    'nombre'    => $this->nombre,
                    'precio'    => $this->precio,
                    'comision_porcentaje' => $this->comision_porcentaje,
                    'categoria' => $this->categoria,
                    'duracion_minutos' => $this->duracion_minutos,
                ]);
        } else {
            Servicio::create([
                'barberia_id' => $this->barberiaId(),
                'nombre'      => $this->nombre,
                'precio'      => $this->precio,
                'comision_porcentaje' => $this->comision_porcentaje,
                'categoria'   => $this->categoria,
                'duracion_minutos' => $this->duracion_minutos,
                'activo'      => true,
            ]);
        }

        $this->reset(['nombre', 'precio', 'comision_porcentaje', 'categoria', 'duracion_minutos', 'editandoId']);
        $this->mostrarForm = false;
    }

    public string $aviso = '';

    public function eliminar(int $id): void
    {
        $servicio = Servicio::where('barberia_id', $this->barberiaId())->findOrFail($id);

        // Si ya se vendió, borrarlo dañaría el historial: se desactiva
        if ($servicio->ventaItems()->exists()) {
            $servicio->update(['activo' => false]);
            $this->aviso = "\"{$servicio->nombre}\" ya tiene ventas, así que se desactivó en lugar de borrarse.";
            return;
        }

        $servicio->delete();
        $this->aviso = '';
    }

    public function toggleActivo(int $id): void
    {
        $servicio = Servicio::where('barberia_id', $this->barberiaId())->findOrFail($id);
        $servicio->update(['activo' => !$servicio->activo]);
    }

    public function cancelar(): void
    {
        $this->resetErrorBag();
        $this->aviso = '';
        $this->reset(['nombre', 'precio', 'comision_porcentaje', 'categoria', 'editandoId']);
        $this->mostrarForm = false;
    }

    public function render()
    {
        $servicios = Servicio::where('barberia_id', $this->barberiaId())
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get();

        return view('livewire.gestion-servicios', [
            'servicios' => $servicios,
            'soloAgenda' => (bool) auth()->user()->barberia?->solo_agenda,
        ])->layout('layouts.app', ['title' => 'Servicios']);
    }
}
