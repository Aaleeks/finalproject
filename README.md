# 🎮 E-SPORTS HUB — Plataforma Competitiva de Torneos y Comunidad Gamer

> **Proyecto Final de Desarrollo Web** listo para producción, basado en la arquitectura de micro-interacciones, diseño responsivo gaming en modo oscuro, gestión integral de torneos con brackets interactivos, salas de partida con chat en directo, tienda e-commerce oficial integrada con pasarelas de pago y panel de administración 100% autónomo.

[![PHP Version](https://img.shields.io/badge/PHP-8.4-777bb4.svg?logo=php)](https://php.net)
[![Laravel Framework](https://img.shields.io/badge/Laravel-12-ff2d20.svg?logo=laravel)](https://laravel.com)
[![Tailwind CSS](https://img.shields.io/badge/TailwindCSS-v4-38bdf8.svg?logo=tailwindcss)](https://tailwindcss.com)
[![Pest Tests](https://img.shields.io/badge/Tests-Passed%20(100%25)-emerald.svg)](https://pestphp.com)
[![License](https://img.shields.io/badge/Licencia-MIT-cyan.svg)](LICENSE)

---

## 📌 Tabla de Contenidos
1. [Descripción General](#-descripción-general)
2. [Requisitos Cumplidos](#-requisitos-cumplidos)
3. [Stack Tecnológico](#-stack-tecnológico)
4. [Cuentas de Demostración](#-cuentas-de-demostración)
5. [Instalación y Despliegue Local](#-instalación-y-despliegue-local)
6. [Estructura del Proyecto y Rutas](#-estructura-del-proyecto-y-rutas)
7. [Pruebas Automatizadas (Testing)](#-pruebas-automatizadas-testing)
8. [Despliegue en Servidor de Producción](#-despliegue-en-servidor-de-producción)
9. [Documentación Adicional](#-documentación-adicional)

---

## 📖 Descripción General

**E-Sports Hub** es un ecosistema web completo orientado a la organización y gestión de torneos competitivos de videojuegos (Valorant, Counter-Strike 2, Rocket League, League of Legends, EA Sports FC 25, etc.). 

Permite a los jugadores:
- Inscribirse en torneos individuales o por escuadras.
- Visualizar cuadros de eliminación directa (*Brackets*) interactivos en tiempo real.
- Disputar partidas en **Salas Privadas de Enfrentamiento** equipadas con chat en directo entre rivales y árbitros, reporte de resultados y subida de captura de pantalla demostrativa.
- Participar en **Foros temáticos por categorías** y debatir en un **Chat Global en vivo**.
- Adquirir productos en la **Tienda Oficial** (camisetas oficiales, periféricos gaming, pases de temporada VIP) con cesta de compra y pasarelas de pago simuladas y compatibles con Stripe y PayPal.
- Disponer de un **Panel de Administración Web Integral** para moderar la comunidad, gestionar usuarios, generar brackets de torneo y controlar pedidos sin necesidad de ejecutar comandos en la terminal.

---

## ✅ Requisitos Cumplidos

| Requisito | Estado | Implementación |
| :--- | :---: | :--- |
| **Gestión de Usuarios** | ✅ Cumplido | Registro, Login con recordatorio de sesión, Logout, Recuperación de contraseña por token, Edición de perfil, Game IDs (Riot, Steam, Discord), Borrado de cuenta (Derecho al Olvido RGPD) y aceptación explícita de privacidad. |
| **Panel de Administración Web** | ✅ Cumplido | Dashboard con métricas en tiempo real, gestión de roles (User/Mod/Admin), suspensiones y baneos con motivo, creación y edición de torneos, generador automático de brackets, validación de partidas y arbitraje, moderación de reportes de chat/foro y control de banners. |
| **Diseño Responsivo & Gaming** | ✅ Cumplido | Estética oscura cyberpunk gaming desarrollada con **Tailwind CSS v4** y Vite, fuentes Orbitron y Rajdhani, tarjetas glassmórficas, sombras neón y compatibilidad móvil, tablet y escritorio. |
| **Comunidad & Chat en Tiempo Real** | ✅ Cumplido | Foro categorizado (Gaming general, Competición, LFG reclutamiento, Guías), hilos fijados/cerrados, respuestas dinámicas, chat global con refresco asíncrono y salas privadas por match. |
| **Tienda Oficial & Pasarela de Pagos** | ✅ Cumplido | Catálogo con filtros y stock en tiempo real, carrito de compra en sesión, checkout con cálculo de envío gratis (>60€), generación de pedidos con factura descargable e integración preparada para Stripe / PayPal. |
| **Monetización & Google AdSense** | ✅ Cumplido | Módulo de banners configurable en Header, Sidebar y Footer con soporte para patrocinadores directos (HyperX, Red Bull) o bloques de Google AdSense mediante Slot ID. |
| **Documentación Técnica & Negocio** | ✅ Cumplido | `README.md` técnico completo, `DISENO.md` (diagrama E-R en Mermaid y flujos de arquitectura) y `PLAN_DE_NEGOCIO.md` (modelo freemium y proyecciones). |

---

## 🛠️ Stack Tecnológico

- **Backend:** PHP 8.4 + Laravel 12 (Controladores fuertemente tipados, middleware personalizado, Eloquent ORM, Seeders y Migraciones estructuradas).
- **Base de Datos:** SQLite (desarrollo) / MySQL 8.0+ (producción).
- **Frontend:** Blade Templates + Tailwind CSS v4 + Vite + JavaScript vanilla para polling asíncrono y modales.
- **Testing:** Pest PHP 5 + PHPUnit (pruebas de características y flujos críticos de usuario).
- **Herramientas de Calidad:** Laravel Pint (estilo de código PSR-12 / Laravel standards) + Laravel Boost.

---

## 🔑 Cuentas de Demostración

La base de datos se inicializa con los siguientes perfiles de prueba preconfigurados con la contraseña `password`:

| Rol | Correo Electrónico | Contraseña | Capacidades |
| :--- | :--- | :--- | :--- |
| **Administrador** | `admin@esportshub.test` | `password` | Acceso total al panel de administración `/admin`, edición de torneos, banners y control de roles. |
| **Moderador** | `mod@esportshub.test` | `password` | Gestión de reportes de chat/foro, resolución de disputas de partidas y arbitraje. |
| **Jugador Pro** | `pablo@esportshub.test` | `password` | Inscrito en torneos, historial de compras, perfil con Riot ID `Pablo#AIM` y partidas activas. |
| **Jugador B** | `faker@esportshub.test` | `password` | Jugador activo en torneos y participante en los foros comunitarios. |
| **Jugador Sancionado** | `toxic@esportshub.test` | `password` | Cuenta con baneo activo para comprobar el bloqueo de acceso al iniciar sesión. |

> 💡 *En la página de inicio de sesión (`/login`) encontrarás botones de **Acceso Rápido** que rellenan automáticamente las credenciales con un solo clic.*

---

## 🚀 Instalación y Despliegue Local

### 1. Clonar el Repositorio
```bash
git clone https://github.com/alejandro/finalproject.git
cd finalproject
```

### 2. Instalar Dependencias de PHP y JavaScript
```bash
composer install
npm install
```

### 3. Configurar Entorno (.env)
```bash
cp .env.example .env
php artisan key:generate
```

Asegúrate de que en el archivo `.env` la conexión a base de datos esté configurada:
```env
DB_CONNECTION=sqlite
APP_URL=http://localhost:8000
```

### 4. Ejecutar Migraciones y Poblar la Base de Datos (Seeders)
```bash
php artisan migrate:fresh --seed
```

### 5. Compilar los Recursos Frontend con Vite
```bash
npm run build
```
*(O `npm run dev` para desarrollo en vivo con Hot Reload)*.

### 6. Iniciar el Servidor de Desarrollo
```bash
php artisan serve
```

Accede a la plataforma abriendo tu navegador en:  
👉 **[http://localhost:8000](http://localhost:8000)**

---

## 📁 Estructura del Proyecto y Rutas

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AdminController.php        # Panel de control web (usuarios, torneos, disputas, tienda, ads)
│   │   ├── AuthController.php         # Registro RGPD, login, logout, recuperación de contraseña
│   │   ├── CommunityController.php    # Foros temáticos, creación de hilos y chat en tiempo real
│   │   ├── HomeController.php         # Landing page de alto impacto con torneos y estadísticas
│   │   ├── LegalController.php        # Política de Privacidad RGPD y Términos de Servicio
│   │   ├── MatchController.php        # Salas privadas de partida, chat de rivales y resultados
│   │   ├── ProfileController.php      # Edición de perfil, Game IDs y borrado de cuenta definitivo
│   │   ├── ReportController.php       # Envío de quejas y reportes a la cola de moderación
│   │   ├── ShopController.php         # Catálogo de tienda, carrito en sesión, checkout y pedidos
│   │   └── TournamentController.php   # Listado de torneos, inscripción y visor de brackets
│   └── Middleware/
│       ├── AdminMiddleware.php        # Restricción de acceso exclusivo a administradores/moderadores
│       └── CheckBannedMiddleware.php  # Expulsión inmediata de usuarios sancionados o baneados
└── Models/
    ├── AdBanner.php
    ├── ChatMessage.php
    ├── ForumCategory.php, ForumThread.php, ForumPost.php
    ├── Order.php, OrderItem.php, Product.php
    ├── Report.php
    ├── Tournament.php, TournamentMatch.php, TournamentParticipant.php
    └── User.php
```

---

## 🧪 Pruebas Automatizadas (Testing)

El proyecto incluye pruebas completas desarrolladas con **Pest PHP** que validan:
- Registro con validación estricta de consentimiento RGPD.
- Bloqueo en inicio de sesión de usuarios suspendidos con mensaje explicativo.
- Borrado voluntario e irreversible de cuenta bajo el derecho al olvido.
- Inscripción a torneos y control de aforo máximo.
- Ciclo completo de la tienda: añadir artículos a la cesta, cálculo de totales y formalización de pedidos.
- Barrera de seguridad en el panel de administración (código HTTP 403 para usuarios sin privilegios).

Para ejecutar los tests automatizados:
```bash
php artisan test
```

---

## 🌐 Despliegue en Servidor de Producción

1. **Configuración de Variables de Entorno en Producción:**
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://tudominio.com
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_DATABASE=esportshub
   DB_USERNAME=usuario_db
   DB_PASSWORD=contrasena_segura
   ```

2. **Optimización de Rutas y Configuración de Laravel:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan storage:link
   ```

3. **Configuración de Nginx (Virtual Host recomendado):**
   ```nginx
   server {
       listen 80;
       server_name tudominio.com;
       root /var/www/finalproject/public;

       add_header X-Frame-Options "SAMEORIGIN";
       add_header X-Content-Type-Options "nosniff";

       index index.php;
       charset utf-8;

       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }

       location ~ \.php$ {
           fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
           fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
           include fastcgi_params;
       }

       location ~ /\.(?!well-known).* {
           deny all;
       }
   }
   ```

---

## 📚 Documentación Adicional

- 📄 **[Documento de Diseño (DISENO.md)](file:///c:/Users/aleja/Documents/GitHub/finalproject/DISENO.md)**: Arquitectura de software, Diagrama Entidad-Relación en Mermaid, flujos de datos y diseño UI/UX.
- 💼 **[Plan de Negocio (PLAN_DE_NEGOCIO.md)](file:///c:/Users/aleja/Documents/GitHub/finalproject/PLAN_DE_NEGOCIO.md)**: Modelo Freemium, análisis de monetización, estudio de mercado y proyecciones financieras.

---

Desarrollado con dedicación para el **Proyecto Final de Desarrollo Web** — 2026.
