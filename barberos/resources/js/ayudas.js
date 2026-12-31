// Ayudas (ⓘ): una sola burbuja para toda la página que muestra para qué sirve
// cada botón. Funciona aunque Livewire vuelva a dibujar la pantalla, porque
// escucha los toques en todo el documento y no en cada símbolo.
const conMouse = window.matchMedia('(hover: hover) and (pointer: fine)');

let burbuja = null;
let actual = null;

const crearBurbuja = () => {
    if (burbuja && document.body.contains(burbuja)) return burbuja;
    burbuja = document.createElement('div');
    burbuja.className = 'ayuda-burbuja';
    burbuja.setAttribute('role', 'tooltip');
    burbuja.hidden = true;
    document.body.appendChild(burbuja);
    return burbuja;
};

const ubicar = (icono) => {
    const caja = icono.getBoundingClientRect();
    const margen = 8;
    const ancho = Math.min(280, window.innerWidth - margen * 2);
    burbuja.style.maxWidth = ancho + 'px';
    burbuja.style.left = '0px';
    burbuja.style.top = '0px';
    const b = burbuja.getBoundingClientRect();

    let left = caja.left + caja.width / 2 - b.width / 2;
    left = Math.max(margen, Math.min(left, window.innerWidth - b.width - margen));

    // Debajo del símbolo; si no cabe, encima
    let top = caja.bottom + 8;
    let arriba = false;
    if (top + b.height > window.innerHeight - margen) {
        top = caja.top - b.height - 8;
        arriba = true;
    }
    burbuja.style.left = left + 'px';
    burbuja.style.top = Math.max(margen, top) + 'px';
    burbuja.style.setProperty('--flecha', (caja.left + caja.width / 2 - left) + 'px');
    burbuja.dataset.lado = arriba ? 'arriba' : 'abajo';
};

const mostrar = (icono) => {
    crearBurbuja();
    actual = icono;
    burbuja.replaceChildren();
    if (icono.dataset.ayudaTitulo) {
        const t = document.createElement('p');
        t.className = 'ayuda-burbuja-titulo';
        t.textContent = icono.dataset.ayudaTitulo;
        burbuja.appendChild(t);
    }
    const p = document.createElement('p');
    p.textContent = icono.dataset.ayuda;
    burbuja.appendChild(p);
    burbuja.hidden = false;
    icono.setAttribute('aria-expanded', 'true');
    ubicar(icono);
};

const ocultar = () => {
    if (!burbuja || burbuja.hidden) return;
    burbuja.hidden = true;
    actual?.setAttribute('aria-expanded', 'false');
    actual = null;
};

const iconoDe = (e) => e.target.closest?.('[data-ayuda]');

// Tocar el símbolo abre o cierra la ayuda; no activa el botón que está al lado.
document.addEventListener('click', (e) => {
    const icono = iconoDe(e);
    if (icono) {
        e.preventDefault();
        e.stopPropagation();
        if (actual === icono && !conMouse.matches) ocultar();
        else mostrar(icono);
        return;
    }
    if (!burbuja?.contains(e.target)) ocultar();
}, true);

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') return ocultar();
    const icono = iconoDe(e);
    if (icono && (e.key === 'Enter' || e.key === ' ')) {
        e.preventDefault();
        actual === icono ? ocultar() : mostrar(icono);
    }
}, true);

// En computador: pasar el mouse por encima
document.addEventListener('mouseover', (e) => {
    if (!conMouse.matches) return;
    const icono = iconoDe(e);
    if (icono && icono !== actual) mostrar(icono);
});
document.addEventListener('mouseout', (e) => {
    if (!conMouse.matches) return;
    const icono = iconoDe(e);
    if (icono && !icono.contains(e.relatedTarget)) ocultar();
});

window.addEventListener('scroll', ocultar, true);
window.addEventListener('resize', ocultar);
document.addEventListener('livewire:navigated', ocultar);
