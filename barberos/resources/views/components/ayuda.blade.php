{{--
    Símbolo de información (ⓘ) que explica para qué sirve un botón.
    En computador se abre al pasar el mouse; en el teléfono, al tocarlo.
    Uso: <x-ayuda texto="Guarda la venta y la suma a la caja del día." />
    Va al lado del botón (nunca dentro), para que tocarlo no active el botón.
    En las listas va junto a cada botón de cada fila.
--}}
@props(['texto', 'titulo' => null])
@php($texto = is_array($texto) ? implode("\n", $texto) : $texto)
<span role="button" tabindex="0"
      {{ $attributes->class('ayuda') }}
      data-ayuda="{{ $texto }}"
      @if($titulo) data-ayuda-titulo="{{ $titulo }}" @endif
      aria-label="¿Para qué sirve{{ $titulo ? ' «' . $titulo . '»' : '' }}? {{ $texto }}"><svg width="15" height="15" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a.75.75 0 000 1.5h.253a.25.25 0 01.244.304l-.459 2.066A1.75 1.75 0 0010.747 15H11a.75.75 0 000-1.5h-.253a.25.25 0 01-.244-.304l.459-2.066A1.75 1.75 0 009.253 9H9z" clip-rule="evenodd"/></svg></span>
