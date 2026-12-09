@extends('layouts.app')

@section('title', 'Términos de Servicio y Normas de Convivencia')

@section('content')
<div class="py-12 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
    <div>
        <h1 class="font-gaming text-3xl sm:text-4xl font-extrabold text-white tracking-wide">
            TÉRMINOS DE SERVICIO & FAIR PLAY
        </h1>
        <p class="text-xs sm:text-sm text-slate-400 mt-2">
            Condiciones de uso de la plataforma E-Sports Hub, normas comunitarias y reglamento de competición.
        </p>
    </div>

    <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 sm:p-10 shadow-xl space-y-8 text-xs sm:text-sm text-slate-300 leading-relaxed">
        <section class="space-y-3">
            <h2 class="font-gaming text-base font-bold text-white uppercase tracking-wider text-cyan-400">
                1. Aceptación de los Términos
            </h2>
            <p>
                El acceso y registro en E-Sports Hub implica la aceptación íntegra de las presentes condiciones de uso. Cualquier usuario que incumpla estas normas podrá ser sancionado con advertencia, suspensión temporal o baneo permanente por el equipo de moderación.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="font-gaming text-base font-bold text-white uppercase tracking-wider text-cyan-400">
                2. Fair Play y Política Anti-Cheating
            </h2>
            <p>
                Queda estrictamente prohibido el uso de software de terceros no autorizado, aimbots, wallhacks, scripts, exploits de mapa o suplantación de identidad (smurfing ilícito en torneos regulados).
            </p>
            <p>
                Los jugadores que disputen torneos oficiales deberán proporcionar captura de pantalla o enlace de comprobación del resultado final de cada partida en la correspondiente sala de juego. En caso de discrepancia, un árbitro designado resolverá la partida de forma inapelable.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="font-gaming text-base font-bold text-white uppercase tracking-wider text-cyan-400">
                3. Normas de Convivencia en Foros y Chats en Vivo
            </h2>
            <p>
                Se prohíbe tajantemente el acoso, los discursos de odio, el lenguaje racista, homófobo o discriminatorio, el spam masivo y el doxxing. La plataforma cuenta con un sistema activo de reportes gestionado en tiempo real desde el panel de administración.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="font-gaming text-base font-bold text-white uppercase tracking-wider text-cyan-400">
                4. Tienda, Pagos y Devoluciones
            </h2>
            <p>
                Las inscripciones a torneos VIP y compras de mercancía oficial se procesan de forma inmediata a través de pasarelas de pago seguras (Stripe y PayPal). Los artículos físicos cuentan con derecho legal de desistimiento de 14 días naturales conforme a la legislación de consumidores de la Unión Europea.
            </p>
        </section>
    </div>
</div>
@endsection

