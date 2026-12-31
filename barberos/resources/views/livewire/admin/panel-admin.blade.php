@php
    $dinero = fn($valor) => '$' . number_format((float) $valor, 0, ',', '.');
    $estados = [
        'al_dia'     => ['Al día', 'badge-green'],
        'por_vencer' => ['Por vencer', 'badge-amber'],
        'en_gracia'  => ['En gracia', 'badge-red'],
        'bloqueada'  => ['Bloqueada', 'badge-red'],
    ];
@endphp
<div class="flex flex-col gap-4">

    <div class="grid grid-cols-2 gap-3 md:grid-cols-5">
        <div class="kpi">
            <p class="kpi-label"><span class="kpi-dot bg-brand-500"></span>Negocios</p>
            <p class="kpi-value">{{ $stats['total'] }}</p>
        </div>
        <div class="kpi">
            <p class="kpi-label"><span class="kpi-dot bg-emerald-500"></span>Activas</p>
            <p class="kpi-value">{{ $stats['activas'] }}</p>
        </div>
        <div class="kpi">
            <p class="kpi-label"><span class="kpi-dot bg-amber-500"></span>En gracia</p>
            <p class="kpi-value">{{ $stats['en_gracia'] }}</p>
        </div>
        <div class="kpi">
            <p class="kpi-label"><span class="kpi-dot bg-rose-500"></span>Bloqueadas</p>
            <p class="kpi-value">{{ $stats['bloqueadas'] }}</p>
        </div>
        <div class="kpi col-span-2 md:col-span-1">
            <p class="kpi-label"><span class="kpi-dot bg-slate-400"></span>Recaudo del mes</p>
            <p class="kpi-value">{{ $dinero($stats['recaudo']) }}</p>
        </div>
    </div>

    @error('devolucion')<div class="alert-error">{{ $message }}</div>@enderror

    <div class="flex items-center justify-end gap-2">
        <button type="button" wire:click="nuevo" class="btn btn-primary">+ Nuevo negocio</button>
        <x-ayuda texto="Da de alta un cliente de Kaixa: tipo de negocio, plan, primer pago y el correo y contraseña con que entrará el dueño." />
    </div>

    <div class="tabla">
        <div class="tabla-head md:grid-cols-[1fr_100px_70px_150px_90px_440px]">
            <span>Negocio</span>
            <span class="text-center">Plan</span>
            <span class="text-center">Ventas</span>
            <span class="text-center">Vence / saldo</span>
            <span class="text-center">Estado</span>
            <span class="text-right">Acciones</span>
        </div>

        @forelse($barberias as $barberia)
            <div wire:key="barberia-{{ $barberia->id }}" class="tabla-row md:grid-cols-[1fr_100px_70px_150px_90px_440px]">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="font-semibold">{{ $barberia->nombre }}</p>
                        <p class="mt-0.5"><span class="badge {{ $barberia->es_salon ? 'bg-pink-50 text-pink-700 ring-pink-600/20' : ($barberia->solo_agenda ? 'badge-green' : 'badge-gray') }}">{{ $barberia->nombre_tipo }}</span></p>
                        <p class="text-xs text-muted">
                            {{ $barberia->propietario ?: '—' }}
                            @if($barberia->telefono) · <a href="tel:{{ $barberia->telefono }}" class="hover:text-brand-700">{{ $barberia->telefono }}</a>@endif
                        </p>
                    </div>
                    <span class="md:hidden">
                        <span class="badge {{ $barberia->activo ? 'badge-green' : 'badge-red' }}">{{ $barberia->activo ? 'Activa' : 'Inactiva' }}</span>
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-xs md:contents md:text-sm">
                    <span class="md:text-center"><span class="badge badge-blue">{{ $barberia->nombre_plan }}</span></span>
                    <span class="text-muted md:text-center md:font-semibold md:text-ink"><span class="dato">Ventas:</span>{{ $barberia->ventas_count }}</span>
                    <span class="md:text-center">
                        @if($barberia->por_uso)
                            <span class="dato">Saldo:</span><span class="{{ $barberia->estado_pago === 'al_dia' ? 'text-muted' : 'text-rose-600' }}">{{ $dinero($barberia->saldo) }}</span>
                            <span class="block text-xs text-muted max-md:inline max-md:ml-1">saldo</span>
                        @elseif($barberia->fecha_vencimiento)
                            <span class="dato">Vence:</span><span class="{{ in_array($barberia->estado_pago, ['en_gracia', 'bloqueada']) ? 'text-rose-600' : 'text-muted' }}">{{ $barberia->fecha_vencimiento->format('d/m/Y') }}</span>
                            <span class="block text-xs max-md:inline max-md:ml-1">
                                <span class="badge {{ $estados[$barberia->estado_pago][1] }}">{{ $barberia->estado_pago === 'al_dia' || $barberia->estado_pago === 'por_vencer' ? $barberia->dias_restantes . ' días' : $estados[$barberia->estado_pago][0] }}</span>
                            </span>
                        @else
                            —
                        @endif
                        @if($barberia->en_contrato_minimo)
                            <span class="block text-[11px] text-muted max-md:inline max-md:ml-1">Contrato hasta {{ $barberia->contrato_hasta->format('d/m/y') }}</span>
                        @endif
                    </span>
                    <span class="hidden text-center md:block">
                        <span class="badge {{ $barberia->activo ? 'badge-green' : 'badge-red' }}">{{ $barberia->activo ? 'Activa' : 'Inactiva' }}</span>
                    </span>
                </div>
                <div class="grid grid-cols-3 gap-2 md:flex md:flex-wrap md:justify-end md:gap-1">
                    <span class="con-ayuda"><button type="button" wire:click="verCredenciales({{ $barberia->id }})" class="btn flex-1 btn-sm btn-violet">Acceso</button><x-ayuda texto="Cambia el correo o la contraseña con que entra el dueño." /></span>
                    <span class="con-ayuda"><button type="button" wire:click="editar({{ $barberia->id }})" class="btn flex-1 btn-sm btn-soft">Editar</button><x-ayuda texto="Cambia los datos, el tipo de negocio, el nivel o el plan." /></span>
                    <span class="con-ayuda"><button type="button" wire:click="abrirPago({{ $barberia->id }})" class="btn flex-1 btn-sm btn-primary">{{ $barberia->por_uso ? 'Recargar' : 'Registrar pago' }}</button><x-ayuda texto="Anota un pago y extiende el vencimiento (o suma saldo en el plan por uso)." /></span>
                    @if((float) $barberia->saldo > 0)
                        <span class="con-ayuda"><button type="button" wire:click="devolverSaldo({{ $barberia->id }})" wire:confirm="¿Devolver a {{ $barberia->nombre }} su saldo a favor de {{ $dinero($barberia->saldo) }}? El saldo queda en $0." class="btn flex-1 btn-sm btn-light">Devolver saldo</button><x-ayuda texto="Deja en $0 el saldo a favor que se le devolvió." /></span>
                    @endif
                    <span class="con-ayuda"><button type="button" wire:click="toggleActivo({{ $barberia->id }})" class="btn flex-1 btn-sm btn-light">{{ $barberia->activo ? 'Desactivar' : 'Activar' }}</button><x-ayuda texto="Desactivar: el negocio no puede entrar hasta que lo actives otra vez. Activar: le devuelve el acceso." /></span>
                    <span class="con-ayuda col-span-2"><button type="button" wire:click="eliminar({{ $barberia->id }})" wire:confirm="¿Seguro? Se borrarán TODOS los datos de {{ $barberia->nombre }}." class="btn flex-1 btn-sm btn-danger">Eliminar</button><x-ayuda texto="Borra el negocio y TODOS sus datos. No se puede deshacer." /></span>
                </div>
            </div>
        @empty
            <p class="tabla-vacia">No hay negocios registrados. Agrega tu primer cliente.</p>
        @endforelse
    </div>

    {{-- Nueva / editar barbería --}}
    @if($mostrarForm)
        <div class="modal-fondo" wire:click.self="cancelar">
            <form wire:submit="guardar" class="modal-panel">
                <h3 class="modal-titulo">{{ $editandoId ? 'Editar negocio' : 'Nuevo negocio' }}</h3>

                @if($errors->any())
                    <div class="alert-error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
                @endif

                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="label con-ayuda" for="tipoNegocio">Tipo de negocio * <x-ayuda texto="Barbería: el sistema completo. Salón de belleza: igual, con colores pastel y profesionales con especialidad. Solo agendamiento: solo agenda, sin caja ni contabilidad." /></label>
                        <select id="tipoNegocio" wire:model.live="tipoNegocio" class="input">
                            @foreach($tipos as $clave => $texto)
                                <option value="{{ $clave }}">{{ $texto }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-muted">
                            @switch($tipoNegocio)
                                @case('salon') Apartado de salón de belleza: colores pastel y profesionales (estilistas, manicuristas y otros) en lugar de barberos. @break
                                @case('agenda') Solo la agenda de citas, reservas en línea, clientes, profesionales y servicios. Sin caja, ventas ni inventario. @break
                                @default Caja, barberos, agenda y reportes de una barbería.
                            @endswitch
                        </p>
                    </div>
                    <div>
                        <label class="label" for="nombre">Nombre del negocio *</label>
                        <input id="nombre" wire:model="nombre" type="text" placeholder="{{ ['salon' => 'Salón Bella Rosa', 'agenda' => 'Consultorio Bienestar'][$tipoNegocio] ?? 'Barbería El Estilo' }}" class="input">
                    </div>
                    <div>
                        <label class="label" for="propietario">Propietario</label>
                        <input id="propietario" wire:model="propietario" type="text" class="input">
                    </div>
                    <div>
                        <label class="label" for="telefono">Teléfono</label>
                        <input id="telefono" wire:model="telefono" type="tel" inputmode="tel" class="input">
                    </div>
                    <div>
                        <label class="label" for="direccion">Dirección</label>
                        <input id="direccion" wire:model="direccion" type="text" class="input">
                    </div>
                    @if($tipoNegocio === 'agenda')
                    <div class="sm:col-span-2">
                        <label class="label">Nivel</label>
                        <p class="rounded-lg bg-slate-50 px-3 py-2.5 text-sm text-muted ring-1 ring-inset ring-slate-200"><span class="font-medium text-ink">Agenda</span> · precio propio de solo agendamiento ({{ $dinero(config('suscripcion.planes.mensual.precio_agenda')) }} al mes), con la agenda, las reservas en línea y los usuarios para profesionales.</p>
                    </div>
                    @else
                    <div class="sm:col-span-2">
                        <label class="label con-ayuda">Nivel * <x-ayuda texto="Base: caja y contabilidad. Pro: además agenda, reservas en línea y usuarios para profesionales." /></label>
                        <div class="segmentado flex w-full">
                            @foreach(config('suscripcion.niveles') as $clave => $datosNivel)
                                <button type="button" wire:click="$set('nivel', '{{ $clave }}')" class="segmento {{ $nivel === $clave ? 'segmento-activo' : '' }}">{{ $datosNivel['nombre'] }}</button>
                            @endforeach
                        </div>
                        <p class="mt-1 text-xs text-muted">{{ config("suscripcion.niveles.{$nivel}.descripcion") }}</p>
                    </div>
                    @endif
                    <div class="sm:col-span-2">
                        <label class="label" for="plan">Plan *</label>
                        <select id="plan" wire:model.live="plan" class="input">
                            @foreach($opciones as $clave => $texto)
                                <option value="{{ $clave }}">{{ $texto }}</option>
                            @endforeach
                        </select>
                        @if($editandoId)
                            <p class="mt-1 text-xs text-muted">Cambiar el plan no cambia la fecha pagada: el nuevo plan se cobra en el siguiente pago. Si pasa al plan por uso, recarga su saldo para que pueda vender.</p>
                        @endif
                    </div>
                    @unless($editandoId)
                        <div>
                            <label class="label" for="email">Correo de acceso *</label>
                            <input id="email" wire:model="email" type="email" inputmode="email" autocomplete="off" class="input">
                        </div>
                        <div>
                            <label class="label" for="password">Contraseña inicial *</label>
                            <input id="password" wire:model="password" type="text" autocomplete="new-password" placeholder="Mínimo 8 caracteres" class="input">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="label" for="valorPago">{{ $plan === 'porcentaje' ? 'Recarga inicial' : 'Primer pago recibido' }}</label>
                            <input id="valorPago" wire:model="valorPago" type="number" min="0" step="1000" inputmode="numeric" class="input">
                            <p class="mt-1 text-xs text-muted">
                                @if($plan === 'porcentaje')
                                    Mínimo {{ $dinero(config('suscripcion.porcentaje.primera_recarga_minima')) }}. Déjalo en 0 si aún no ha pagado: no podrá entrar hasta recargar.
                                @else
                                    Déjalo en 0 si aún no ha pagado: tendrá {{ config('suscripcion.dias_gracia') }} días de gracia.
                                @endif
                                @unless($tipoNegocio === 'agenda') Se anota en los gastos del negocio. @endunless
                            </p>
                        </div>
                        <label class="flex items-center gap-2 text-sm sm:col-span-2">
                            <input type="checkbox" wire:model="cobrarInstalacion" class="rounded border-slate-300 text-brand-700">
                            Pagó la instalación y entrega ({{ $dinero(config('suscripcion.instalacion')) }})
                        </label>
                        <p class="text-xs text-muted sm:col-span-2">Comparte el correo y la contraseña con el cliente para que pueda entrar.</p>
                    @endunless
                </div>

                <div class="grid grid-cols-2 gap-2 sm:flex sm:justify-end">
                    <button type="button" wire:click="cancelar" class="btn btn-light">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    @endif

    {{-- Registrar pago o recarga --}}
    @if($mostrarPago && $pagoDe)
        <div class="modal-fondo" wire:click.self="cerrarPago">
            <form wire:submit="registrarPago" class="modal-panel">
                <div>
                    <h3 class="modal-titulo">{{ $pagoDe->por_uso ? 'Recargar saldo' : 'Registrar pago' }}</h3>
                    <p class="mt-1 text-xs text-muted">
                        {{ $pagoDe->nombre }} · Plan {{ $pagoDe->nombre_plan }}
                        @if($pagoDe->por_uso)
                            · Saldo actual {{ $dinero($pagoDe->saldo) }}
                        @elseif($pagoDe->fecha_vencimiento)
                            · Pagado hasta {{ $pagoDe->fecha_vencimiento->format('d/m/Y') }}
                        @endif
                    </p>
                </div>

                @if($errors->any())
                    <div class="alert-error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
                @endif

                <div class="grid gap-3 sm:grid-cols-2">
                    @if($pagoDe->plan === 'mensual')
                        <div>
                            <label class="label con-ayuda" for="pagoCantidad">Meses que paga <x-ayuda texto="Cuántos meses cubre este pago. La fecha de vencimiento se corre esa cantidad de meses." /></label>
                            <input id="pagoCantidad" wire:model.live.debounce.400ms="pagoCantidad" type="number" min="1" max="24" inputmode="numeric" class="input">
                        </div>
                    @endif
                    <div class="{{ $pagoDe->plan === 'mensual' ? '' : 'sm:col-span-2' }}">
                        <label class="label" for="pagoValor">Valor recibido</label>
                        <input id="pagoValor" wire:model="pagoValor" type="number" min="0" step="1000" inputmode="numeric" class="input">
                    </div>
                    <div>
                        <label class="label" for="pagoMetodo">Método</label>
                        <select id="pagoMetodo" wire:model="pagoMetodo" class="input">
                            <option value="transferencia">Transferencia</option>
                            <option value="efectivo">Efectivo</option>
                            <option value="tarjeta">Tarjeta</option>
                        </select>
                    </div>
                    <div>
                        <label class="label" for="pagoNota">Nota</label>
                        <input id="pagoNota" wire:model="pagoNota" type="text" placeholder="Referencia, opcional" class="input">
                    </div>
                </div>
                @unless($pagoDe->instalacion_pagada)
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" wire:model="pagoInstalacion" class="rounded border-slate-300 text-brand-700">
                        También pagó la instalación y entrega ({{ $dinero(config('suscripcion.instalacion')) }})
                    </label>
                @endunless
                <p class="text-xs text-muted">
                    @if($pagoDe->por_uso)
                        El valor se suma al saldo. Cada venta descuenta el {{ str_replace('.', ',', $pagoDe->porcentaje_uso) }}% de su valor.
                    @else
                        Si paga dentro de los días de gracia, el periodo sigue desde su vencimiento; si ya estaba bloqueada, desde hoy.
                    @endif
                    @if($pagoDe->tiene_caja) El pago queda anotado en los gastos del negocio. @endif
                </p>

                <div class="grid grid-cols-2 gap-2 sm:flex sm:justify-end">
                    <button type="button" wire:click="cerrarPago" class="btn btn-light">Cancelar</button>
                    <span class="con-ayuda"><button type="submit" class="btn btn-primary flex-1">Guardar pago</button><x-ayuda texto="Registra el pago, actualiza el vencimiento o el saldo y lo anota en los gastos del negocio como «Suscripción Kaixa»." /></span>
                </div>
            </form>
        </div>
    @endif

    {{-- Credenciales --}}
    @if($mostrarCredenciales)
        <div class="modal-fondo" wire:click.self="cerrarCredenciales">
            <form wire:submit="actualizarCredenciales" class="modal-panel">
                <div>
                    <h3 class="modal-titulo con-ayuda">Datos de acceso <x-ayuda texto="Cambia el correo o pon una contraseña nueva para el dueño del negocio, por ejemplo si la olvidó." /></h3>
                    <p class="mt-1 text-xs text-muted">Correo actual: <span class="font-semibold text-ink">{{ $credencialesEmail }}</span></p>
                </div>

                @if($errors->any())
                    <div class="alert-error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
                @endif

                <div>
                    <label class="label" for="nuevoEmail">Correo</label>
                    <input id="nuevoEmail" wire:model="nuevoEmail" type="email" inputmode="email" class="input">
                </div>
                <div>
                    <label class="label" for="nuevaPassword">Nueva contraseña</label>
                    <input id="nuevaPassword" wire:model="nuevaPassword" type="text" autocomplete="new-password" placeholder="Déjala vacía para no cambiarla" class="input">
                </div>

                <div class="grid grid-cols-2 gap-2 sm:flex sm:justify-end">
                    <button type="button" wire:click="cerrarCredenciales" class="btn btn-light">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    @endif
</div>
