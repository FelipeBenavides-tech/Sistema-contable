<?php

namespace App\Support;

use App\Models\Barberia;
use App\Models\User;

/**
 * Pasos del tutorial de bienvenida. Cambian según quién entra
 * (dueño, barbero o profesional, administrador de Kaixa o cliente)
 * y según el tipo de negocio y el plan.
 */
class Tutorial
{
    // Íconos (trazos SVG de 24x24), los mismos del menú
    private const ICONOS = [
        'hola'       => 'M15.182 15.182a4.5 4.5 0 01-6.364 0M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm-.375 0h.008v.015h-.008V9.75zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75zm-.375 0h.008v.015h-.008V9.75z',
        'servicios'  => 'M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z',
        'caja'       => 'M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z',
        'ventas'     => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
        'clientes'   => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
        'membresias' => 'M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z',
        'reportes'   => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
        'agenda'     => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
        'reagendar'  => 'M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99',
        'negocio'    => 'M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z',
        'enlace'     => 'M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244',
        'pago'       => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z',
        'escudo'     => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
        'mas'        => 'M12 4.5v15m7.5-7.5h-15',
        'ayuda'      => 'M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z',
    ];

    /** @return array<int, array{titulo: string, texto: string, icono: string}> */
    public static function pasos(?User $user): array
    {
        if (!$user) {
            return [];
        }

        $pasos = match (true) {
            $user->isAdmin()                    => self::admin(),
            $user->esBarbero()                  => self::profesional($user->barberia),
            (bool) $user->barberia?->solo_agenda => self::soloAgenda($user->barberia),
            default                             => self::dueno($user->barberia),
        };

        $nombre = \Illuminate\Support\Str::of($user->name)->explode(' ')->first();
        array_unshift($pasos, self::paso('hola', '¡Hola, ' . $nombre . '! Bienvenido a Kaixa',
            'En un minuto te mostramos lo principal. Puedes saltarlo y verlo cuando quieras desde «Ver tutorial» en el menú.'));
        $pasos[] = self::pasoAyudas($user->isAdmin());

        return $pasos;
    }

    /** Pasos del panel "Mis citas" del cliente (no inicia sesión: entra con su enlace). */
    public static function pasosCliente(Barberia $barberia): array
    {
        return [
            self::paso('hola', 'Bienvenido a tu panel de citas',
                'Aquí ves tus reservas en ' . $barberia->nombre . ' sin necesidad de contraseña.'),
            self::paso('agenda', 'Tus próximas citas',
                'Cada cita muestra el día, la hora, con quién es y cuánto cuesta. Si falta pagar el anticipo, aquí mismo lo pagas.'),
            self::paso('reagendar', 'Cambiar o cancelar',
                'Con «Escoger otra hora» mueves tu cita; con «Cancelar» la anulas. Si cancelas a tiempo, el anticipo te queda como saldo a favor.'),
            self::paso('mas', 'Reservar otra cita',
                'Toca «+ Reservar una cita»: tus datos ya quedan llenos, solo escoges servicio, con quién, día y hora.'),
            self::paso('enlace', 'Guarda este enlace',
                'Es tu acceso personal. Guárdalo en favoritos y no lo compartas. Si lo pierdes, en la página de reservas te lo enviamos al correo. Busca el símbolo ⓘ para saber qué hace cada botón.'),
        ];
    }

    private static function dueno(?Barberia $b): array
    {
        $pasos = [
            self::paso('servicios', 'Primero: tus servicios y tu equipo',
                'En «Servicios» crea lo que ofreces con su precio y duración. En «' . voc('Profesionales', $b) . '» agrega a tu equipo con su porcentaje de comisión. Con eso ya puedes vender.'),
            self::paso('caja', 'Caja del día',
                'Para cobrar: toca los servicios o productos, escoge quién atendió y cómo pagó (efectivo, Nequi, combinado o fiado) y toca «Registrar cobro». Arriba ves lo que llevas hoy.'),
            self::paso('ventas', 'Historial de ventas',
                'Revisa las ventas de cualquier día. Si te equivocaste, puedes editar o eliminar una venta: pide motivo y contraseña y queda registrado quién lo hizo.'),
            self::paso('clientes', 'Clientes y cartera',
                'Guarda a tus clientes con su celular y cumpleaños. A los que les fías, en «Cartera» les ves lo que deben y les registras los pagos.'),
            self::paso('membresias', 'Membresías',
                'Vende planes de varias visitas, por ejemplo «5 cortes al mes». En la caja, el servicio se descuenta de sus visitas en lugar de cobrarse.'),
            self::paso('reportes', 'Inventario, gastos y reportes',
                'Lleva el stock de tus productos, anota los gastos del negocio y en «Reportes» mira ingresos, comisiones y ganancia del mes. Descárgalos en Excel o PDF.'),
        ];

        if ($b?->es_pro) {
            $pasos[] = self::paso('agenda', 'Agenda y reservas en línea',
                'En «Agenda» ves las citas del día por ' . voc('profesional', $b) . ' y las cobras con un toque. En «' . voc('mi_negocio', $b) . '» activas tu página para que los clientes reserven y paguen el anticipo solos.');
        } else {
            $pasos[] = self::paso('agenda', '¿Quieres agenda de citas?',
                'Con el plan Pro tienes agenda, reservas en línea con anticipo y un usuario para cada ' . voc('profesional', $b) . '. Míralo en «Mi plan».');
        }

        $pasos[] = self::paso('negocio', voc('mi_negocio', $b) . ' y Mi plan',
            'En «' . voc('mi_negocio', $b) . '» pon el nombre y el logo que salen en los reportes. En «Mi plan» ves hasta cuándo está pago Kaixa y cómo renovarlo.');

        return $pasos;
    }

    private static function soloAgenda(?Barberia $b): array
    {
        return [
            self::paso('servicios', 'Primero: tus servicios y tu equipo',
                'En «Servicios» crea lo que ofreces con su duración. En «' . voc('Profesionales', $b) . '» agrega a tu equipo y, si quieres, dale a cada uno su usuario para ver su agenda.'),
            self::paso('agenda', 'Agenda de citas',
                'Ves las citas del día, una columna por ' . voc('profesional', $b) . '. Toca «+ Nueva cita» para agendar y marca cada cita como atendida, no vino o cancelada. En «Horarios» defines cuándo trabaja cada uno.'),
            self::paso('enlace', 'Reservas en línea',
                'En «' . voc('mi_negocio', $b) . '» activas tu página de reservas: compártela y tus clientes reservan solos, incluso pagando un anticipo.'),
            self::paso('clientes', 'Clientes',
                'Cada cliente que agendas queda guardado con su celular, sus visitas y sus próximas citas.'),
            self::paso('pago', 'Mi plan',
                'Aquí ves hasta cuándo está pago Kaixa y cómo renovarlo.'),
        ];
    }

    private static function profesional(?Barberia $b): array
    {
        $pasos = [
            self::paso('agenda', 'Tu agenda',
                'Aquí ves solo tus citas. Toca un día de la semana para cambiar de día; debajo de cada día ves cuántas citas tienes.'),
            self::paso('reagendar', 'Agendar y reagendar',
                'Con «+ Agendar» le apartas una cita a un cliente. Si no puedes atender una, toca «No puedo · Reagendar» y escoge otra hora: el cliente lo verá y podrá aceptarla.'),
        ];

        if (!$b?->solo_agenda) {
            $pasos[] = self::paso('caja', 'Tus servicios del día',
                'Al lado ves cuántos servicios has atendido hoy y cuánto llevas de comisión.');
        }

        return $pasos;
    }

    private static function admin(): array
    {
        return [
            self::paso('negocio', 'Tus negocios',
                'Arriba ves cuántos negocios tienes, cuáles están al día, en gracia o bloqueados y lo recaudado en el mes.'),
            self::paso('mas', 'Nuevo negocio',
                'Con «+ Nuevo negocio» das de alta un cliente: tipo de negocio, nivel, plan, primer pago y el correo y contraseña del dueño.'),
            self::paso('pago', 'Pagos y recargas',
                'Cuando un negocio te pague, toca «Registrar pago» (o «Recargar» en el plan por uso). Su vencimiento se corre solo.'),
            self::paso('escudo', 'Acceso y estado',
                '«Acceso» cambia el correo o la contraseña del dueño. «Desactivar» le corta el ingreso sin borrar nada. «Eliminar» borra todo y no se puede deshacer.'),
        ];
    }

    private static function pasoAyudas(bool $admin): array
    {
        return self::paso('ayuda', 'Busca el símbolo ⓘ',
            'Junto a los botones verás este símbolo. Tócalo (o pasa el mouse) y te explica para qué sirve. '
            . ($admin ? 'Puedes ver este tutorial otra vez desde «Ver tutorial», arriba.' : 'Puedes ver este tutorial otra vez desde «Ver tutorial» en el menú.'));
    }

    private static function paso(string $icono, string $titulo, string $texto): array
    {
        return ['titulo' => $titulo, 'texto' => $texto, 'icono' => self::ICONOS[$icono]];
    }
}
