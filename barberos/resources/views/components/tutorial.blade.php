{{--
    Ventana del tutorial de bienvenida, paso a paso.
    - pasos:    lista de ['titulo', 'texto', 'icono'] (ver App\Support\Tutorial)
    - abierto:  si sale apenas carga la página (código JS que da true o false)
    - alCerrar: código JS que se ejecuta al terminar o saltar el tutorial
    Se vuelve a abrir con el evento de ventana "abrir-tutorial".
--}}
@props(['pasos', 'abierto' => 'false', 'alCerrar' => ''])
@if(count($pasos))
<div x-data="{
        abierto: {{ $abierto }},
        paso: 0,
        pasos: @js($pasos),
        get actual() { return this.pasos[this.paso] },
        get ultimo() { return this.paso === this.pasos.length - 1 },
        siguiente() { this.ultimo ? this.cerrar() : this.paso++ },
        anterior() { if (this.paso > 0) this.paso-- },
        cerrar() { this.abierto = false; {{ $alCerrar }} },
     }"
     x-init="$watch('abierto', v => { if (v) $nextTick(() => $refs.siguiente?.focus()) }); if (abierto) $nextTick(() => $refs.siguiente?.focus())"
     @abrir-tutorial.window="paso = 0; abierto = true"
     @keydown.escape.window="abierto && cerrar()"
     @keydown.right.window="abierto && siguiente()"
     @keydown.left.window="abierto && anterior()"
     x-show="abierto" x-cloak
     class="tutorial-fondo">
    <div class="tutorial-panel" role="dialog" aria-modal="true" aria-labelledby="tutorial-titulo" aria-describedby="tutorial-texto">
        <div class="flex items-center justify-between gap-3">
            <p class="text-xs font-medium text-muted">
                Paso <span x-text="paso + 1"></span> de <span x-text="pasos.length"></span>
            </p>
            <button type="button" @click="cerrar()" class="text-sm font-medium text-muted hover:text-ink">Saltar tutorial</button>
        </div>

        {{-- Barra de avance --}}
        <div class="flex gap-1" aria-hidden="true">
            <template x-for="(p, i) in pasos" :key="i">
                <button type="button" @click="paso = i" tabindex="-1"
                        class="h-1.5 flex-1 rounded-full transition-colors"
                        :class="i <= paso ? 'bg-brand-600' : 'bg-slate-200'"></button>
            </template>
        </div>

        <div class="flex flex-col items-center gap-3 py-2 text-center">
            <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-700 ring-1 ring-inset ring-brand-100">
                <svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path :d="actual.icono"/></svg>
            </span>
            <h2 id="tutorial-titulo" class="text-lg font-semibold text-ink" x-text="actual.titulo"></h2>
            <p id="tutorial-texto" class="max-w-sm text-sm leading-relaxed text-slate-600" x-text="actual.texto"></p>
        </div>

        <div class="grid grid-cols-2 gap-2">
            <button type="button" @click="anterior()" :disabled="paso === 0" class="btn btn-light">Anterior</button>
            <button type="button" x-ref="siguiente" @click="siguiente()" class="btn btn-primary"
                    x-text="ultimo ? '¡Empezar!' : 'Siguiente'"></button>
        </div>
    </div>
</div>
@endif
