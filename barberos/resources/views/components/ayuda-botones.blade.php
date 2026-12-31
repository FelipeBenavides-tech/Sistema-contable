{{--
    Explica de una vez los botones que se repiten en cada fila de una lista
    (Editar, Eliminar...). Así no se llena la lista de símbolos ⓘ repetidos.
    Uso: <x-ayuda-botones de="cada venta" :texto="['Ver: ...', 'Editar: ...']" />
--}}
@props(['de', 'texto'])
<div {{ $attributes->class('flex justify-end') }}>
    <span class="con-ayuda text-xs font-medium text-muted">
        Botones de {{ $de }}
        <x-ayuda :titulo="'Botones de ' . $de" :texto="$texto" />
    </span>
</div>
