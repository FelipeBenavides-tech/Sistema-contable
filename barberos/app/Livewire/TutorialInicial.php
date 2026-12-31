<?php

namespace App\Livewire;

use App\Support\Tutorial;
use Livewire\Attributes\Renderless;
use Livewire\Component;

/**
 * Tutorial de bienvenida: sale solo la primera vez que la persona entra.
 * Después se puede abrir otra vez desde "Ver tutorial" en el menú.
 */
class TutorialInicial extends Component
{
    public bool $mostrar = false;

    public function mount(): void
    {
        $this->mostrar = auth()->check() && auth()->user()->tutorial_visto_at === null;
    }

    // Lo termina o lo salta: no se le vuelve a mostrar solo
    #[Renderless]
    public function marcarVisto(): void
    {
        $user = auth()->user();
        if ($user && $user->tutorial_visto_at === null) {
            $user->forceFill(['tutorial_visto_at' => now()])->save();
        }
        $this->mostrar = false;
    }

    public function render()
    {
        return view('livewire.tutorial-inicial', [
            'pasos' => Tutorial::pasos(auth()->user()),
        ]);
    }
}
