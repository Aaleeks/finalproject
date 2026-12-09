# 📐 Documento de Diseño y Arquitectura de Software: E-Sports Hub

Este documento detalla la arquitectura técnica, el modelo de datos Entidad-Relación, los diagramas de secuencia/flujo funcional y el sistema de diseño visual implementado en la plataforma **E-Sports Hub**.

---

## 1. Arquitectura General del Sistema

El sistema sigue el patrón arquitectónico **Modelo-Vista-Controlador (MVC)** sobre el framework **Laravel 12** con soporte de tipado estricto en PHP 8.4, complementado con un pipeline de frontend optimizado mediante **Vite** y **Tailwind CSS v4**.

```mermaid
flowchart TD
    Client["Navegador del Usuario (Móvil / Desktop)"] -->|Peticiones HTTP / HTTPS| Nginx["Servidor Web (Nginx / PHP-FPM)"]
    Nginx --> LaravelRouter["Laravel Routing & Middleware (Auth / Admin / Banned)"]
    
    subgraph Backend_Application ["Backend E-Sports Hub (Laravel 12)"]
        LaravelRouter --> AuthCtrl["AuthController / ProfileController"]
        LaravelRouter --> TournCtrl["TournamentController / MatchController"]
        LaravelRouter --> CommCtrl["CommunityController / ReportController"]
        LaravelRouter --> ShopCtrl["ShopController"]
        LaravelRouter --> AdminCtrl["AdminController (Panel Web Autónomo)"]
        
        AuthCtrl --> EloquentORM["Eloquent ORM Models"]
        TournCtrl --> EloquentORM
        CommCtrl --> EloquentORM
        ShopCtrl --> EloquentORM
        AdminCtrl --> EloquentORM
    end

    EloquentORM --> Database[("Base de Datos (SQLite / MySQL)")]
    Client -.->|Polling Asíncrono de Mensajes| CommCtrl
    Client -.->|Pasarela de Pagos| StripePayment["Stripe / PayPal API Sandbox"]
```

---

## 2. Diagrama Entidad-Relación (E-R)

A continuación se muestra el esquema relacional de la base de datos con todas las entidades, claves primarias (`PK`), claves foráneas (`FK`), restricciones y cardinalidades:

```mermaid
erDiagram
    USERS ||--o{ TOURNAMENT_PARTICIPANTS : "se inscribe en"
    USERS ||--o{ MATCHES : "juega como player1/player2"
    USERS ||--o{ MATCH_MESSAGES : "envia mensajes en match"
    USERS ||--o{ CHAT_MESSAGES : "escribe en chat global"
    USERS ||--o{ FORUM_THREADS : "crea temas"
    USERS ||--o{ FORUM_POSTS : "responde en foros"
    USERS ||--o{ ORDERS : "realiza compras"
    USERS ||--o{ REPORTS : "emite o recibe reportes"

    TOURNAMENTS ||--o{ TOURNAMENT_PARTICIPANTS : "contiene"
    TOURNAMENTS ||--o{ MATCHES : "se divide en rondas de"
    MATCHES ||--o{ MATCH_MESSAGES : "dispone de chat privado"

    FORUM_CATEGORIES ||--o{ FORUM_THREADS : "agrupa"
    FORUM_THREADS ||--o{ FORUM_POSTS : "recibe respuestas"

    ORDERS ||--o{ ORDER_ITEMS : "incluye"
    PRODUCTS ||--o{ ORDER_ITEMS : "es vendido en"

    USERS {
        bigint id PK
        string name "Unique Gamer Tag"
        string email "Unique Email"
        string password "Bcrypt Hash"
        string role "user, moderator, admin"
        string avatar "URL o ruta local"
        text bio "Biografia jugador"
        string riot_id "Tag Riot Games"
        string steam_id "ID de Steam"
        string discord_tag "Usuario Discord"
        boolean is_banned "Estado sancion"
        text ban_reason "Motivo suspension"
        timestamp gdpr_accepted_at "Aceptacion RGPD"
        timestamps timestamps
    }

    TOURNAMENTS {
        bigint id PK
        string title "Nombre del torneo"
        string slug "Unique Slug"
        string game "Valorant, CS2, etc."
        text description "Detalles"
        text rules "Reglamento"
        string format "single_elimination"
        string banner "URL Imagen"
        string prize_pool "Bolsa de premios"
        decimal entry_fee "Cuota inscripcion"
        boolean is_vip "Torneo VIP"
        int max_participants "4, 8, 16, 32"
        datetime start_date "Fecha inicio"
        string status "draft, open, in_progress, completed"
        bigint winner_id FK
        bigint created_by FK
        timestamps timestamps
    }

    TOURNAMENT_PARTICIPANTS {
        bigint id PK
        bigint tournament_id FK
        bigint user_id FK
        int seed "Semilla clasificatoria"
        string status "registered, checked_in, eliminated, winner"
        datetime registered_at
        timestamps timestamps
    }

    MATCHES {
        bigint id PK
        bigint tournament_id FK
        int round "Numero de ronda (1, 2, 3)"
        string round_name "Cuartos, Semis, Final"
        int match_number "Identificador relativo"
        bigint player1_id FK
        bigint player2_id FK
        bigint winner_id FK
        int player1_score "Puntuacion P1"
        int player2_score "Puntuacion P2"
        string status "pending, ready, ongoing, dispute, finished"
        string proof_image "Captura de victoria"
        text dispute_reason "Motivo conflicto"
        datetime scheduled_at
        timestamps timestamps
    }

    MATCH_MESSAGES {
        bigint id PK
        bigint match_id FK
        bigint user_id FK
        text message "Mensaje privado"
        timestamps timestamps
    }

    CHAT_MESSAGES {
        bigint id PK
        bigint user_id FK
        string channel "Canal general"
        text message "Texto del mensaje"
        timestamps timestamps
    }

    FORUM_CATEGORIES {
        bigint id PK
        string name "Nombre de la categoria"
        string slug "Unique Slug"
        string description "Descripcion"
        string icon "Icono visual"
        string badge_color "Color distintivo"
        int display_order "Posicion"
        timestamps timestamps
    }

    FORUM_THREADS {
        bigint id PK
        bigint forum_category_id FK
        bigint user_id FK
        string title "Titulo del debate"
        string slug "Unique Slug"
        text content "Cuerpo del mensaje inicial"
        boolean is_pinned "Fijado en portada"
        boolean is_locked "Cerrado por moderador"
        int views_count "Contador de lecturas"
        timestamps timestamps
    }

    FORUM_POSTS {
        bigint id PK
        bigint forum_thread_id FK
        bigint user_id FK
        text content "Respuesta"
        timestamps timestamps
    }

    PRODUCTS {
        bigint id PK
        string name "Nombre del articulo"
        string slug "Unique Slug"
        text description "Especificaciones"
        decimal price "Precio de venta"
        int stock "Inventario disponible"
        string image "Foto del producto"
        string category "merchandise, peripherals, passes"
        boolean is_active "Visible en tienda"
        timestamps timestamps
    }

    ORDERS {
        bigint id PK
        bigint user_id FK
        string order_number "ORD-XXXXXX"
        decimal subtotal "Importe sin envio"
        decimal shipping "Gastos de envio"
        decimal total "Importe total"
        string payment_method "stripe, paypal, test_card"
        string payment_status "pending, paid, refunded"
        string order_status "processing, shipped, delivered"
        string transaction_id "ID pasarela"
        string shipping_name "Destinatario"
        string shipping_address "Direccion"
        string shipping_city "Ciudad"
        string shipping_postal_code "CP"
        string shipping_country "Pais"
        text customer_notes "Instrucciones de entrega"
        timestamps timestamps
    }

    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        string product_name "Nombre historico"
        decimal price "Precio congelado"
        int quantity "Unidades"
        timestamps timestamps
    }

    REPORTS {
        bigint id PK
        bigint reporter_id FK
        bigint reported_user_id FK
        string reportable_type "chat_message, forum_post, match, user"
        bigint reportable_id "ID del elemento"
        string reason "Motivo de la denuncia"
        text details "Explicacion adicional"
        string status "pending, reviewed, dismissed, resolved"
        text action_taken "Resolucion"
        bigint resolved_by FK
        timestamps timestamps
    }

    AD_BANNERS {
        bigint id PK
        string title "Nombre del anuncio"
        string position "header, sidebar, footer"
        string ad_type "custom_banner, google_adsense"
        string sponsor_name "Marca partner"
        string image_url "Creatividad"
        string target_url "Enlace"
        text adsense_code "Slot ID de Google"
        boolean is_active "Estado emision"
        timestamps timestamps
    }
```

---

## 3. Flujos Críticos de la Aplicación

### 3.1. Flujo de Autenticación, RGPD y Control de Sanciones
```mermaid
sequenceDiagram
    autonumber
    actor Usuario
    participant Frontend as Navegador / Blade
    participant Controller as AuthController
    participant Middleware as CheckBannedMiddleware
    participant DB as Base de Datos

    Usuario->>Frontend: Rellena formulario de Registro
    Note over Usuario,Frontend: Debe marcar Checkbox RGPD obligatorio
    Frontend->>Controller: POST /register (con gdpr_consent = true)
    Controller->>DB: INSERT INTO users (gdpr_accepted_at = now())
    Controller-->>Frontend: Redirige con sesión iniciada a /

    Usuario->>Frontend: Inicia sesión POST /login
    Frontend->>Controller: Verifica credenciales
    Controller->>Middleware: Evalúa usuario autenticado
    alt Usuario está marcado como is_banned = true
        Middleware-->>Frontend: Cierra sesión, invalida token y muestra motivo de ban
    else Usuario con estado activo
        Middleware-->>Frontend: Permite navegación a panel o juego
    end
```

### 3.2. Ciclo de Vida de Torneos y Brackets
```mermaid
flowchart TD
    Start["Torneo Creado (Status: Open)"] --> RegisterPlayers["Jugadores se inscriben (Join Tournament)"]
    RegisterPlayers --> CheckCapacity{"¿Cupo Máximo Alcanzado?"}
    
    CheckCapacity -- No --> WaitPlayers["Espera más inscripciones"]
    CheckCapacity -- Sí --> AutoBrackets["Disparador Automático: generateBrackets()"]
    
    WaitPlayers --> AdminForce["Opcional: Administrador pulsa '⚡ Brackets' en panel"]
    AdminForce --> AutoBrackets
    
    AutoBrackets --> MatchReady["Se generan Matches de Ronda 1 (Status: Ready)"]
    MatchReady --> Room["Jugadores entran a Sala Privada de Partida"]
    Room --> PlayMatch["Acuerdan partida por chat y juegan"]
    PlayMatch --> SubmitResult["Subida de Marcador + Captura de Victoria"]
    
    SubmitResult --> Conflict{"¿Hay Disputa?"}
    Conflict -- Sí --> DisputeState["Estado 'Dispute': Se alerta a Moderadores"]
    DisputeState --> AdminResolve["Árbitro valida resultado desde /admin/partidas"]
    AdminResolve --> AdvanceWinner["Avanza el ganador a Semifinales / Final"]
    Conflict -- No --> AdvanceWinner
    
    AdvanceWinner --> FinalMatch{"¿Era la Gran Final?"}
    FinalMatch -- No --> NextRound["Crea partida de siguiente ronda"]
    FinalMatch -- Sí --> CrownChampion["Torneo 'Completed' + Winner ID coronado 🏆"]
```

### 3.3. Ciclo de Compra en la Tienda Oficial
```mermaid
sequenceDiagram
    autonumber
    actor Comprador
    participant Tienda as ShopController
    participant Sesion as Carrito en Sesión
    participant DB as Base de Datos (Orders / Stock)

    Comprador->>Tienda: Explora catálogo /tienda
    Comprador->>Tienda: Añade producto a la cesta (POST /cesta/anadir/{id})
    Tienda->>Sesion: Almacena producto y cantidad
    Comprador->>Tienda: Accede a /checkout
    Note over Tienda: Calcula Envío (Gratis si subtotal > 60€)
    Comprador->>Tienda: Envía formulario de envío y selecciona pago (Stripe / Test Card)
    Tienda->>DB: Inicia Transacción SQL
    Tienda->>DB: Crea registro en 'orders' con orden única ORD-XXXX
    Tienda->>DB: Inserta 'order_items' congelando precio unitario
    Tienda->>DB: Decrementa stock en tabla 'products'
    Tienda->>DB: Commit Transacción
    Tienda->>Sesion: Limpia la cesta de compra
    Tienda-->>Comprador: Redirige a Recibo / Factura imprimible /mis-pedidos/{id}
```

---

## 4. Guía de Estilo y Sistema de Diseño Visual (UI/UX)

La plataforma utiliza una estética de alta gama inspirada en plataformas profesionales como **Faceit, Discord y Twitch**:

- **Color de Fondo Principal:** `#090d16` (Deep Space Slate) para minimizar la fatiga visual.
- **Color de Tarjetas y Paneles:** `#111827` / `#131b2e` con bordes sutiles en `#1e293b`.
- **Acento Primario (Cian Neón):** `#06b6d4` para botones principales, indicadores de estado e hipervínculos.
- **Acento Secundario (Índigo/Violeta):** `#8b5cf6` para gradientes de interacción y badges de categoría.
- **Alertas y Sanciones:** Verde esmeralda `#10b981` (éxitos/ganadores) y Rosa carmesí `#f43f5e` (baneos, disputas y cancelaciones).
- **Tipografías:**
  - `Orbitron`: Títulos principales, marcadores numéricos y logotipos esports.
  - `Rajdhani`: Botones técnicos, badges de estado y encabezados secundarios.
  - `Inter / Instrument Sans`: Textos de lectura, comentarios y reglamentos.
- **Diseño Responsivo:** 100% adaptable mediante el grid system de Tailwind CSS con breakpoints para móvil (`sm`), tablet (`md`) y pantallas grandes (`lg`, `xl`).

