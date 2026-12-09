@extends('layouts.app')

@section('title', 'Política de Privacidad y Protección de Datos (RGPD)')

@section('content')
<div class="py-12 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
    <div>
        <div class="flex items-center space-x-2 text-xs text-slate-400 mb-2">
            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-cyan-950 text-cyan-400 border border-cyan-800">
                Reglamento (UE) 2016/679
            </span>
            <span>•</span>
            <span>Última actualización: Noviembre 2026</span>
        </div>
        <h1 class="font-gaming text-3xl sm:text-4xl font-extrabold text-white tracking-wide">
            POLÍTICA DE PRIVACIDAD Y PROTECCIÓN DE DATOS (RGPD)
        </h1>
        <p class="text-xs sm:text-sm text-slate-400 mt-2">
            En E-Sports Hub nos comprometemos a garantizar la total privacidad y seguridad de los datos de nuestros usuarios de conformidad con el Reglamento General de Protección de Datos (RGPD UE 2016/679) y la Ley Orgánica 3/2018 (LOPDGDD).
        </p>
    </div>

    <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 sm:p-10 shadow-xl space-y-8 text-xs sm:text-sm text-slate-300 leading-relaxed">

        <!-- 1. Responsable del Tratamiento -->
        <section class="space-y-3">
            <h2 class="font-gaming text-base font-bold text-white uppercase tracking-wider text-cyan-400">
                1. Responsable del Tratamiento
            </h2>
            <p>
                El responsable del tratamiento de los datos recabados en este sitio web es:
            </p>
            <ul class="list-disc pl-5 space-y-1 text-slate-400">
                <li><strong>Identidad:</strong> E-Sports Hub Plataforma Digital S.L.</li>
                <li><strong>NIF/CIF:</strong> B-87654321</li>
                <li><strong>Domicilio Social:</strong> Paseo de la Castellana 120, 28046 Madrid, España.</li>
                <li><strong>Contacto Delegado de Protección de Datos (DPO):</strong> dpo@esportshub.test</li>
            </ul>
        </section>

        <!-- 2. Datos Recabados y Finalidad -->
        <section class="space-y-3">
            <h2 class="font-gaming text-base font-bold text-white uppercase tracking-wider text-cyan-400">
                2. Datos Recabados y Finalidad del Tratamiento
            </h2>
            <p>
                Tratamos los datos que nos facilitas con las siguientes finalidades explícitas y legítimas:
            </p>
            <ul class="list-disc pl-5 space-y-2 text-slate-400">
                <li><strong>Gestión de Cuentas de Usuario:</strong> Registro, autenticación, control de perfiles y recuperación de contraseñas.</li>
                <li><strong>Organización de Competiciones & Torneos:</strong> Generación de llaves/brackets, emparejamientos mediante Game IDs (Riot ID, Steam ID, Discord Tag) y acreditación de ganadores de premios en metálico.</li>
                <li><strong>Comunidad y Chats en Vivo:</strong> Moderación de salas de chat y foros comunitarios para garantizar un entorno libre de toxicidad, trampas y conductas ilícitas.</li>
                <li><strong>Comercio Electrónico y Gestión de Pedidos:</strong> Procesamiento de pedidos de merchandise y equipamiento, facturación, cobros seguros mediante pasarelas certificadas (Stripe y PayPal) y logística de entrega.</li>
            </ul>
        </section>

        <!-- 3. Base Legal -->
        <section class="space-y-3">
            <h2 class="font-gaming text-base font-bold text-white uppercase tracking-wider text-cyan-400">
                3. Base Jurídica del Tratamiento
            </h2>
            <p>
                La base jurídica para el tratamiento de tus datos es el <strong>consentimiento explícito e inequívoco</strong> manifestado mediante la casilla de verificación obligatoria en el formulario de registro, así como la <strong>ejecución de un contrato</strong> (términos de servicio de torneos y compraventas de la tienda).
            </p>
        </section>

        <!-- 4. Conservación de los Datos -->
        <section class="space-y-3">
            <h2 class="font-gaming text-base font-bold text-white uppercase tracking-wider text-cyan-400">
                4. Plazo de Conservación de Datos
            </h2>
            <p>
                Tus datos personales se conservarán mientras mantengas activa tu cuenta en la plataforma. En el momento en que solicites la supresión de tu cuenta desde tu panel de perfil, tus datos serán eliminados permanentemente, salvo los estrictamente necesarios para el cumplimiento de obligaciones legales tributarias o mercantiles.
            </p>
        </section>

        <!-- 5. Derechos del Usuario (ARCO / RGPD) -->
        <section class="space-y-3 p-6 rounded-xl bg-slate-900 border border-cyan-500/30">
            <h2 class="font-gaming text-base font-bold text-white uppercase tracking-wider text-cyan-400">
                5. Derechos del Interesado (Derechos RGPD)
            </h2>
            <p>
                De acuerdo con el Reglamento General de Protección de Datos (RGPD), puedes ejercer en cualquier momento los siguientes derechos:
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div class="p-3 rounded-lg bg-slate-950 border border-slate-800">
                    <strong class="text-white block mb-1">✓ Derecho de Acceso:</strong>
                    <span class="text-xs text-slate-400">Consultar qué datos personales tenemos registrados sobre ti.</span>
                </div>
                <div class="p-3 rounded-lg bg-slate-950 border border-slate-800">
                    <strong class="text-white block mb-1">✓ Derecho de Rectificación:</strong>
                    <span class="text-xs text-slate-400">Modificar o corregir cualquier dato inexacto desde tu perfil de usuario.</span>
                </div>
                <div class="p-3 rounded-lg bg-slate-950 border border-slate-800">
                    <strong class="text-rose-400 block mb-1">✓ Derecho de Supresión ("Al Olvido"):</strong>
                    <span class="text-xs text-slate-400">Borrar tu cuenta y todos tus datos personales con un solo clic desde la pestaña de configuración.</span>
                </div>
                <div class="p-3 rounded-lg bg-slate-950 border border-slate-800">
                    <strong class="text-white block mb-1">✓ Limitación y Portabilidad:</strong>
                    <span class="text-xs text-slate-400">Solicitar una copia estructurada de tus datos y limitar su tratamiento.</span>
                </div>
            </div>
            <p class="pt-2 text-xs text-slate-400">
                Puedes ejercer directamente el borrado de cuenta en: <a href="{{ route('profile.edit') }}" class="text-cyan-400 hover:underline">Configuración de Perfil → Supresión RGPD</a>. Asimismo, tienes derecho a presentar una reclamación ante la Agencia Española de Protección de Datos (AEPD - <a href="https://www.aepd.es" target="_blank" class="text-cyan-400 hover:underline">www.aepd.es</a>).
            </p>
        </section>

        <!-- 6. Seguridad y Encriptación -->
        <section class="space-y-3">
            <h2 class="font-gaming text-base font-bold text-white uppercase tracking-wider text-cyan-400">
                6. Medidas de Seguridad y Cifrado
            </h2>
            <p>
                Aplicamos algoritmos criptográficos robustos de un solo sentido (Bcrypt) para almacenar las contraseñas, protocolos HTTPS con cifrado TLS 1.3 en todas las conexiones y canales seguros para la gestión de transacciones económicas conforme a las normas de seguridad PCI-DSS.
            </p>
        </section>

    </div>
</div>
@endsection

