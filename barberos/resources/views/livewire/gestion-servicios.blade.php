<div class="flex flex-col gap-4">

    <div class="flex items-center justify-between gap-3">
        <p class="text-sm text-muted">{{ $servicios->where('activo', true)->count() }} activos de {{ $servicios->count() }}</p>
        <span class="con-ayuda"><button type="button" wire:click="nuevo" class="btn flex-1 btn-accent">+ Nuevo servicio</button><x-ayuda texto="Crea un servicio (corte, barba, tinte…) con su precio y duración. Los servicios activos aparecen en la caja y en la agenda." /></span>
    </div>

    @if($aviso)
        <div class="alert-warning">{{ $aviso }}</div>
    @endif

    <div class="tabla">
        <div class="tabla-head md:grid-cols-[1fr_110px_120px_100px_330px]">
            <span>Nombre</span>
            <span class="text-center">Tipo</span>
            <span class="text-right">Precio</span>
            <span class="text-center">Estado</span>
            <span class="text-right">Acciones</span>
        </div>

        @forelse($servicios as $servicio)
            <div wire:key="servicio-{{ $servicio->id }}" class="tabla-row md:grid-cols-[1fr_110px_120px_100px_330px]">
                <div class="flex items-center justify-between gap-2">
                    <span class="min-w-0">
                        <span class="block font-semibold">{{ $servicio->nombre }}</span>
                        @if($servicio->categoria === 'servicio')
                            <span class="block text-xs text-muted">
                                {{ $servicio->duracion_minutos }} min
                                @unless($soloAgenda)
                                    · Comisión {{ $servicio->comision_porcentaje !== null ? rtrim(rtrim(number_format($servicio->comision_porcentaje, 2, ',', '.'), '0'), ',') . '%' : 'del ' . voc('profesional') }}
                                @endunless
                            </span>
                        @endif
                    </span>
                    <span class="text-base font-semibold text-ink md:hidden">${{ number_format($servicio->precio, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center gap-2 md:contents">
                    <span class="md:text-center"><span class="badge {{ $servicio->categoria === 'producto' ? 'badge-amber' : 'badge-blue' }}">{{ ucfirst($servicio->categoria) }}</span></span>
                    <span class="hidden text-right font-semibold text-ink md:block">${{ number_format($servicio->precio, 0, ',', '.') }}</span>
                    <span class="md:text-center"><span class="badge {{ $servicio->activo ? 'badge-green' : 'badge-red' }}">{{ $servicio->activo ? 'Activo' : 'Inactivo' }}</span></span>
                </div>
                <div class="grid grid-cols-3 gap-2 md:flex md:justify-end md:gap-1">
                    <span class="con-ayuda"><button type="button" wire:click="editar({{ $servicio->id }})" class="btn flex-1 btn-sm btn-soft">Editar</button><x-ayuda texto="Cambia nombre, precio, duración o comisión." /></span>
                    <span class="con-ayuda"><button type="button" wire:click="toggleActivo({{ $servicio->id }})" class="btn flex-1 btn-sm btn-light">{{ $servicio->activo ? 'Desactivar' : 'Activar' }}</button><x-ayuda texto="Desactivar: lo oculta de la caja y la agenda sin borrarlo. Activar: lo vuelve a mostrar." /></span>
                    <span class="con-ayuda"><button type="button" wire:click="eliminar({{ $servicio->id }})" wire:confirm="¿Seguro que deseas eliminar este servicio?" class="btn flex-1 btn-sm btn-danger">Eliminar</button><x-ayuda texto="Lo borra. Si ya tiene ventas, solo se desactiva para no dañar el historial." /></span>
                </div>
            </div>
        @empty
            <p class="tabla-vacia">Aún no hay servicios. Agrega cortes, barbas y demás para venderlos en la caja.</p>
        @endforelse
    </div>

    @if($mostrarForm)
        <div class="modal-fondo" wire:click.self="cancelar">
            <form wire:submit="guardar" class="modal-panel">
                <h3 class="modal-titulo">{{ $editandoId ? 'Editar servicio' : 'Nuevo servicio' }}</h3>

                @if($errors->any())
                    <div class="alert-error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
                @endif

                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="label" for="nombre">Nombre</label>
                        <input id="nombre" wire:model="nombre" type="text" placeholder="{{ voc('profesional') === 'barbero' ? 'Corte clásico' : 'Manicure semipermanente' }}" class="input" autofocus>
                    </div>
                    <div>
                        <label class="label" for="precio">Precio (COP)</label>
                        <input id="precio" wire:model="precio" type="number" inputmode="numeric" min="0" step="1000" class="input">
                    </div>
                    <div>
                        <label class="label con-ayuda" for="categoria">Tipo <x-ayuda texto="Servicio: lo hace un profesional y le genera comisión. Producto: algo que se vende (una bebida, por ejemplo) y no genera comisión." /></label>
                        <select id="categoria" wire:model.live="categoria" class="input">
                            <option value="servicio">{{ $soloAgenda ? 'Servicio' : 'Servicio (genera comisión)' }}</option>
                            <option value="producto">{{ $soloAgenda ? 'Producto' : 'Producto (sin comisión)' }}</option>
                        </select>
                    </div>
                    @if($categoria === 'servicio')
                        <div>
                            <label class="label" for="duracion">Duración (minutos)</label>
                            <input id="duracion" wire:model="duracion_minutos" type="number" inputmode="numeric" min="5" max="600" step="5" class="input">
                            <p class="mt-1 text-xs text-muted">Se usa para separar el tiempo en la agenda.</p>
                        </div>
                        @unless($soloAgenda)
                            <div>
                                <label class="label con-ayuda" for="comision">Comisión para el {{ voc('profesional') }} (%) <x-ayuda texto="Porcentaje del precio que gana quien hace este servicio. Si lo dejas vacío se usa el porcentaje propio de cada profesional." /></label>
                                <input id="comision" wire:model="comision_porcentaje" type="number" inputmode="decimal" min="0" max="100" step="1" placeholder="La del {{ voc('profesional') }}" class="input">
                                <p class="mt-1 text-xs text-muted">Déjalo vacío para usar el porcentaje de cada {{ voc('profesional') }}.</p>
                            </div>
                        @endunless
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-2 sm:flex sm:justify-end">
                    <button type="button" wire:click="cancelar" class="btn btn-light">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    @endif
</div>
