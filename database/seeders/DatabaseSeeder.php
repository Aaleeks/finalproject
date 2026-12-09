<?php

namespace Database\Seeders;

use App\Models\AdBanner;
use App\Models\ChatMessage;
use App\Models\ForumCategory;
use App\Models\ForumThread;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Report;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\TournamentParticipant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        $admin = User::create([
            'name' => 'Admin Esports',
            'email' => 'admin@esportshub.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'avatar' => 'https://images.unsplash.com/photo-1566492031773-4f4e44671857?w=150&auto=format&fit=crop&q=80',
            'bio' => 'Head Admin & Tournament Director at E-Sports Hub.',
            'riot_id' => 'Admin#EUW',
            'steam_id' => 'admin_esports_765',
            'discord_tag' => 'Admin#0001',
            'gdpr_accepted_at' => now(),
        ]);

        $moderator = User::create([
            'name' => 'Mod Valkyrie',
            'email' => 'mod@esportshub.test',
            'password' => Hash::make('password'),
            'role' => 'moderator',
            'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80',
            'bio' => 'Lead Community Moderator. Fair play is our priority.',
            'riot_id' => 'Valkyrie#VLR',
            'discord_tag' => 'Valkyrie#1337',
            'gdpr_accepted_at' => now(),
        ]);

        $user1 = User::create([
            'name' => 'Pablo ProGamer',
            'email' => 'pablo@esportshub.test',
            'password' => Hash::make('password'),
            'role' => 'user',
            'avatar' => 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=150&auto=format&fit=crop&q=80',
            'bio' => 'Aim God & Duelist main in Valorant. Top 500 EU.',
            'riot_id' => 'Pablo#AIM',
            'steam_id' => 'pablopro99',
            'discord_tag' => 'Pablo#9999',
            'gdpr_accepted_at' => now(),
        ]);

        $user2 = User::create([
            'name' => 'Faker Fan',
            'email' => 'faker@esportshub.test',
            'password' => Hash::make('password'),
            'role' => 'user',
            'avatar' => 'https://images.unsplash.com/photo-1570295999919-56ceb5ecca61?w=150&auto=format&fit=crop&q=80',
            'bio' => 'Midlaner enthusiast. Azir and Ahri specialist.',
            'riot_id' => 'HideOnBush#EU',
            'steam_id' => 'midlane_god',
            'discord_tag' => 'Faker#1234',
            'gdpr_accepted_at' => now(),
        ]);

        $user3 = User::create([
            'name' => 'TenZ Clone',
            'email' => 'tenz@esportshub.test',
            'password' => Hash::make('password'),
            'role' => 'user',
            'avatar' => 'https://images.unsplash.com/photo-1527980965255-d3b416303d12?w=150&auto=format&fit=crop&q=80',
            'bio' => 'Clicking heads and making highlights.',
            'riot_id' => 'TenZ#SEN',
            'discord_tag' => 'TenZ#7777',
            'gdpr_accepted_at' => now(),
        ]);

        $user4 = User::create([
            'name' => 'S1mple Aim',
            'email' => 's1mple@esportshub.test',
            'password' => Hash::make('password'),
            'role' => 'user',
            'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&auto=format&fit=crop&q=80',
            'bio' => 'AWP legend. CS2 Global Elite.',
            'steam_id' => 's1mple_navi',
            'discord_tag' => 'S1mple#1111',
            'gdpr_accepted_at' => now(),
        ]);

        $user5 = User::create([
            'name' => 'ToxicPlayer',
            'email' => 'toxic@esportshub.test',
            'password' => Hash::make('password'),
            'role' => 'user',
            'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=150&auto=format&fit=crop&q=80',
            'bio' => 'Just playing games.',
            'riot_id' => 'Toxic#RAGE',
            'is_banned' => true,
            'ban_reason' => 'Conducta antideportiva continuada y lenguaje tóxico en sala de torneo.',
            'gdpr_accepted_at' => now(),
        ]);

        // 2. Tournaments & Brackets
        $t1 = Tournament::create([
            'title' => 'Valorant Champions Masters 2026',
            'slug' => 'valorant-champions-masters-2026',
            'game' => 'Valorant',
            'description' => 'Torneo eliminatorio oficial 1v1 y por escuadras con los mejores tiradores del servidor europeo. Formato al mejor de 3 mapas.',
            'rules' => "1. Todos los jugadores deben ingresar a la sala 10 minutos antes.\n2. Prohibido el uso de exploits o software de terceros.\n3. Se debe adjuntar captura de pantalla de victoria al finalizar cada match.",
            'format' => 'single_elimination',
            'banner' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=1200&auto=format&fit=crop&q=80',
            'prize_pool' => '1.500 €',
            'entry_fee' => 0.00,
            'is_vip' => false,
            'max_participants' => 8,
            'start_date' => now()->addDays(2),
            'status' => 'open',
            'created_by' => $admin->id,
        ]);

        $t2 = Tournament::create([
            'title' => 'CS2 Summer Major Pro Circuit',
            'slug' => 'cs2-summer-major-pro-circuit',
            'game' => 'Counter-Strike 2',
            'description' => 'El mayor torneo competitivo de CS2 de la temporada. Partidas intensas y retransmisión oficial en directo.',
            'rules' => 'Partidas en servidores tickrate 128 (Valve Premier). Desconexiones de más de 5 minutos implican derrota por abandono.',
            'format' => 'single_elimination',
            'banner' => 'https://images.unsplash.com/photo-1511512578047-dfb367046420?w=1200&auto=format&fit=crop&q=80',
            'prize_pool' => '2.500 €',
            'entry_fee' => 10.00,
            'is_vip' => true,
            'max_participants' => 8,
            'start_date' => now()->subDay(),
            'status' => 'in_progress',
            'created_by' => $admin->id,
        ]);

        $t3 = Tournament::create([
            'title' => 'Rocket League 2v2 Spring Cup',
            'slug' => 'rocket-league-2v2-spring-cup',
            'game' => 'Rocket League',
            'description' => 'Goles aéreos, pases milimétricos y máxima velocidad sobre ruedas.',
            'rules' => 'Partidas de 5 minutos clásicas. Servidor Europa.',
            'format' => 'single_elimination',
            'banner' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=1200&auto=format&fit=crop&q=80',
            'prize_pool' => '500 €',
            'entry_fee' => 0.00,
            'is_vip' => false,
            'max_participants' => 4,
            'start_date' => now()->subDays(5),
            'status' => 'completed',
            'winner_id' => $user1->id,
            'created_by' => $admin->id,
        ]);

        $t4 = Tournament::create([
            'title' => 'League of Legends SoloQ Invitational',
            'slug' => 'league-of-legends-soloq-invitational',
            'game' => 'League of Legends',
            'description' => 'Duelo en el Abismo de los Lamentos 1v1. Primera sangre, 100 súbditos o primera torre.',
            'rules' => 'Mapa: Howling Abyss (Abismo de los Lamentos). Blind Pick con 3 bans por chat.',
            'format' => 'single_elimination',
            'banner' => 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc?w=1200&auto=format&fit=crop&q=80',
            'prize_pool' => '750 €',
            'entry_fee' => 5.00,
            'is_vip' => true,
            'max_participants' => 8,
            'start_date' => now()->addDays(6),
            'status' => 'open',
            'created_by' => $admin->id,
        ]);

        // Participants for T1 (Valorant)
        TournamentParticipant::create(['tournament_id' => $t1->id, 'user_id' => $user1->id, 'seed' => 1, 'status' => 'registered']);
        TournamentParticipant::create(['tournament_id' => $t1->id, 'user_id' => $user2->id, 'seed' => 2, 'status' => 'registered']);
        TournamentParticipant::create(['tournament_id' => $t1->id, 'user_id' => $user3->id, 'seed' => 3, 'status' => 'registered']);

        // Participants & Matches for T2 (CS2 - in progress)
        $p1 = TournamentParticipant::create(['tournament_id' => $t2->id, 'user_id' => $user1->id, 'seed' => 1, 'status' => 'checked_in']);
        $p2 = TournamentParticipant::create(['tournament_id' => $t2->id, 'user_id' => $user4->id, 'seed' => 2, 'status' => 'checked_in']);
        $p3 = TournamentParticipant::create(['tournament_id' => $t2->id, 'user_id' => $user2->id, 'seed' => 3, 'status' => 'checked_in']);
        $p4 = TournamentParticipant::create(['tournament_id' => $t2->id, 'user_id' => $user3->id, 'seed' => 4, 'status' => 'checked_in']);

        // Match 1: Semifinal A (user1 vs user4) -> finished
        $m1 = TournamentMatch::create([
            'tournament_id' => $t2->id,
            'round' => 1,
            'round_name' => 'Semifinal 1',
            'match_number' => 1,
            'player1_id' => $user1->id,
            'player2_id' => $user4->id,
            'winner_id' => $user1->id,
            'player1_score' => 2,
            'player2_score' => 1,
            'status' => 'finished',
            'scheduled_at' => now()->subHours(4),
        ]);

        // Match 2: Semifinal B (user2 vs user3) -> ongoing
        $m2 = TournamentMatch::create([
            'tournament_id' => $t2->id,
            'round' => 1,
            'round_name' => 'Semifinal 2',
            'match_number' => 2,
            'player1_id' => $user2->id,
            'player2_id' => $user3->id,
            'winner_id' => null,
            'player1_score' => 1,
            'player2_score' => 0,
            'status' => 'ongoing',
            'scheduled_at' => now()->subMinutes(30),
        ]);

        // Match 3: Gran Final (user1 vs pending)
        $m3 = TournamentMatch::create([
            'tournament_id' => $t2->id,
            'round' => 2,
            'round_name' => 'Gran Final',
            'match_number' => 3,
            'player1_id' => $user1->id,
            'player2_id' => null,
            'winner_id' => null,
            'player1_score' => 0,
            'player2_score' => 0,
            'status' => 'pending',
            'scheduled_at' => now()->addHours(2),
        ]);

        // Match Messages for ongoing match (m2)
        $m2->messages()->create([
            'user_id' => $user2->id,
            'message' => '¡Hola TenZ! Ya estoy conectado al servidor de calentamiento. ¿Empezamos?',
        ]);
        $m2->messages()->create([
            'user_id' => $user3->id,
            'message' => '¡Buenas! Entro en 2 minutos, terminando de configurar la mirilla.',
        ]);

        // 3. Forum Categories, Threads & Posts
        $catGeneral = ForumCategory::create([
            'name' => 'Comunidad & Gaming General',
            'slug' => 'comunidad-general',
            'description' => 'Charlas generales sobre videojuegos, setups, novedades del sector y debates amistosos.',
            'icon' => 'gamepad-2',
            'badge_color' => 'indigo',
            'display_order' => 1,
        ]);

        $catTournaments = ForumCategory::create([
            'name' => 'Torneos & Competición',
            'slug' => 'torneos-competicion',
            'description' => 'Discusiones de torneos en curso, dudas sobre reglamentos, emparejamientos y resultados.',
            'icon' => 'trophy',
            'badge_color' => 'amber',
            'display_order' => 2,
        ]);

        $catLFG = ForumCategory::create([
            'name' => 'Reclutamiento de Equipos (LFG)',
            'slug' => 'reclutamiento-equipos-lfg',
            'description' => 'Busca equipo para competir o publica vacantes para tu escuadra de esports.',
            'icon' => 'users',
            'badge_color' => 'emerald',
            'display_order' => 3,
        ]);

        $catGuides = ForumCategory::create([
            'name' => 'Guías, Tácticas & Setups',
            'slug' => 'guias-tacticas-setups',
            'description' => 'Aprende de los mejores: alineaciones de Valorant, smokes de CS2 y configuraciones de sensibilidad.',
            'icon' => 'book-open',
            'badge_color' => 'cyan',
            'display_order' => 4,
        ]);

        // Threads
        $tGeneral = ForumThread::create([
            'forum_category_id' => $catGeneral->id,
            'user_id' => $admin->id,
            'title' => '¡Bienvenidos al nuevo E-Sports Hub! Normas de convivencia y hoja de ruta',
            'slug' => 'bienvenidos-esports-hub-normas-hoja-de-ruta',
            'content' => "¡Hola a todos los jugadores!\n\nInauguramos oficialmente E-Sports Hub, una plataforma diseñada por y para la comunidad competitiva. Aquí podréis inscribiros en torneos con premios en metálico, seguir brackets interactivos, compartir vuestro talento y conectar con otros jugadores.\n\nPor favor, recordad respetar las políticas de la comunidad y mantener el juego limpio.",
            'is_pinned' => true,
            'is_locked' => false,
            'views_count' => 342,
        ]);

        $tGeneral->posts()->create([
            'user_id' => $user1->id,
            'content' => '¡Enhorabuena por el lanzamiento! La interfaz oscura es brutal. Con muchas ganas de empezar el torneo de Valorant.',
        ]);
        $tGeneral->posts()->create([
            'user_id' => $user2->id,
            'content' => 'Excelente plataforma. Esperamos torneos de League of Legends con frecuencia.',
        ]);

        $tLFG = ForumThread::create([
            'forum_category_id' => $catLFG->id,
            'user_id' => $user1->id,
            'title' => '[VALORANT] Busco Iniciador / Smoker nivel Inmortal para circuito competitivo',
            'slug' => 'valorant-busco-iniciador-smoker-inmortal',
            'content' => 'Somos un núcleo de 3 jugadores con amplia experiencia en scrims y torneos nacionales. Buscamos compañeros comprometidos para entrenar 3 días por semana en horario de tarde-noche.',
            'is_pinned' => false,
            'is_locked' => false,
            'views_count' => 129,
        ]);

        // 4. Products for E-Sports Shop
        $prod1 = Product::create([
            'name' => 'Camiseta Oficial E-Sports Hub Pro Jersey 2026',
            'slug' => 'camiseta-oficial-esports-hub-pro-jersey-2026',
            'description' => 'Camiseta técnica de poliéster transpirable con tecnología aerodinámica para largas sesiones de juego. Logo bordado en alta definición.',
            'price' => 39.99,
            'stock' => 50,
            'image' => 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=600&auto=format&fit=crop&q=80',
            'category' => 'merchandise',
            'is_active' => true,
        ]);

        $prod2 = Product::create([
            'name' => 'Teclado Mecánico RGB Pro Gaming 75% Switch Red',
            'slug' => 'teclado-mecanico-rgb-pro-gaming-75',
            'description' => 'Switches ópticos lineales ultra rápidos, keycaps PBT de doble inyección y cable USB-C desmontable.',
            'price' => 89.95,
            'stock' => 20,
            'image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=600&auto=format&fit=crop&q=80',
            'category' => 'peripherals',
            'is_active' => true,
        ]);

        $prod3 = Product::create([
            'name' => 'Ratón Gaming Ultraligero Wireless 49g',
            'slug' => 'raton-gaming-ultraligero-wireless-49g',
            'description' => 'Sensor óptico de 26.000 DPI, polling rate de hasta 4000Hz y peso pluma para máximo control y reflejos.',
            'price' => 69.50,
            'stock' => 15,
            'image' => 'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?w=600&auto=format&fit=crop&q=80',
            'category' => 'peripherals',
            'is_active' => true,
        ]);

        $prod4 = Product::create([
            'name' => 'Pase de Temporada VIP Hub Pass (6 Meses)',
            'slug' => 'pase-de-temporada-vip-hub-pass',
            'description' => 'Acceso sin coste a todos los torneos de pago, insignia dorada en perfil y foro, y prioridad de emparejamiento.',
            'price' => 24.99,
            'stock' => 999,
            'image' => 'https://images.unsplash.com/photo-1579546929518-9e396f3cc809?w=600&auto=format&fit=crop&q=80',
            'category' => 'passes',
            'is_active' => true,
        ]);

        $prod5 = Product::create([
            'name' => 'Alfombrilla Gaming XXL Extended Speed (900x400mm)',
            'slug' => 'alfombrilla-gaming-xxl-extended-speed',
            'description' => 'Superficie de microfibra de deslizamiento ultra suave con bordes cosidos reforzados e iluminación RGB periférica.',
            'price' => 29.90,
            'stock' => 35,
            'image' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=600&auto=format&fit=crop&q=80',
            'category' => 'merchandise',
            'is_active' => true,
        ]);

        // Demo Order for Pablo
        $order = Order::create([
            'user_id' => $user1->id,
            'order_number' => 'ORD-'.strtoupper(Str::random(8)),
            'subtotal' => 69.89,
            'shipping' => 0.00,
            'total' => 69.89,
            'payment_method' => 'stripe',
            'payment_status' => 'paid',
            'order_status' => 'delivered',
            'transaction_id' => 'ch_3Nkp9147vQ4DmoK3',
            'shipping_name' => 'Pablo ProGamer',
            'shipping_email' => 'pablo@esportshub.test',
            'shipping_address' => 'Calle Gran Vía 42, 3º B',
            'shipping_city' => 'Madrid',
            'shipping_postal_code' => '28013',
            'shipping_country' => 'España',
            'customer_notes' => 'Por favor dejar en portería si no estoy.',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $prod1->id,
            'product_name' => $prod1->name,
            'price' => 39.99,
            'quantity' => 1,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $prod5->id,
            'product_name' => $prod5->name,
            'price' => 29.90,
            'quantity' => 1,
        ]);

        // 5. Global Chat Messages
        ChatMessage::create([
            'user_id' => $admin->id,
            'channel' => 'general',
            'message' => '¡Hola a todos! Recordad que las inscripciones del torneo de Valorant cierran en 48 horas.',
        ]);

        ChatMessage::create([
            'user_id' => $user1->id,
            'channel' => 'general',
            'message' => '¡Ya estoy registrado! Preparando las tácticas en Bind y Ascent.',
        ]);

        ChatMessage::create([
            'user_id' => $user2->id,
            'channel' => 'general',
            'message' => '¿Alguien para jugar unas clasificatorias ahora?',
        ]);

        ChatMessage::create([
            'user_id' => $user3->id,
            'channel' => 'general',
            'message' => 'Yo me apunto en 10 mins, agrégame por Discord.',
        ]);

        // 6. Reports for Admin/Moderator Panel
        Report::create([
            'reporter_id' => $user1->id,
            'reported_user_id' => $user5->id,
            'reportable_type' => 'user',
            'reportable_id' => $user5->id,
            'reason' => 'Lenguaje inapropiado y ofensivo en chat.',
            'details' => 'El usuario comenzó a insultar a los compañeros tras perder una ronda en la clasificatoria.',
            'status' => 'resolved',
            'action_taken' => 'Usuario baneado permanentemente del sistema de emparejamiento.',
            'resolved_by' => $moderator->id,
        ]);

        Report::create([
            'reporter_id' => $user2->id,
            'reported_user_id' => $user3->id,
            'reportable_type' => 'chat_message',
            'reportable_id' => 3,
            'reason' => 'Spam de enlaces no autorizados.',
            'details' => 'Publicó repetidas veces enlaces de invitación sin consentimiento.',
            'status' => 'pending',
        ]);

        // 7. Ad Banners (Google AdSense & Sponsors)
        AdBanner::create([
            'title' => 'HyperX Cloud III Gaming Headset - Sonido Legendario',
            'position' => 'sidebar',
            'ad_type' => 'custom_banner',
            'sponsor_name' => 'HyperX',
            'image_url' => 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=400&auto=format&fit=crop&q=80',
            'target_url' => 'https://row.hyperx.com/',
            'is_active' => true,
        ]);

        AdBanner::create([
            'title' => 'Red Bull Gaming Ground - Da alas a tus partidas',
            'position' => 'header',
            'ad_type' => 'custom_banner',
            'sponsor_name' => 'Red Bull',
            'image_url' => 'https://images.unsplash.com/photo-1526738549149-8e07eca6c147?w=1200&auto=format&fit=crop&q=80',
            'target_url' => 'https://www.redbull.com/es-es/tags/gaming',
            'is_active' => true,
        ]);

        AdBanner::create([
            'title' => 'Espacio Publicitario Google AdSense',
            'position' => 'footer',
            'ad_type' => 'google_adsense',
            'sponsor_name' => 'Google AdSense',
            'adsense_code' => 'ca-pub-9876543210987654',
            'is_active' => true,
        ]);
    }
}
