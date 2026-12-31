<div>
    <x-tutorial :pasos="$pasos" :abierto="$mostrar ? 'true' : 'false'" al-cerrar="$wire.marcarVisto()" />
</div>
