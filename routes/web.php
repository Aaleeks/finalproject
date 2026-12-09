<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\TournamentController;
use Illuminate\Support\Facades\Route;

// --- PUBLIC & GENERAL ROUTES ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/politica-privacidad', [LegalController::class, 'privacyPolicy'])->name('legal.privacy');
Route::get('/terminos-servicio', [LegalController::class, 'termsOfService'])->name('legal.terms');

// --- AUTHENTICATION ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- TOURNAMENTS & MATCHES ---
Route::get('/torneos', [TournamentController::class, 'index'])->name('tournaments.index');
Route::get('/torneos/{tournament:slug}', [TournamentController::class, 'show'])->name('tournaments.show');
Route::get('/torneos/{tournament:slug}/brackets', [TournamentController::class, 'brackets'])->name('tournaments.brackets');

Route::middleware('auth')->group(function () {
    Route::post('/torneos/{tournament:slug}/inscribirse', [TournamentController::class, 'join'])->name('tournaments.join');
    Route::post('/torneos/{tournament:slug}/abandonar', [TournamentController::class, 'leave'])->name('tournaments.leave');
});

Route::get('/partidas/{match}', [MatchController::class, 'show'])->name('matches.show');
Route::get('/partidas/{match}/messages', [MatchController::class, 'getMessages'])->name('matches.messages.get');

Route::middleware('auth')->group(function () {
    Route::post('/partidas/{match}/messages', [MatchController::class, 'sendMessage'])->name('matches.messages.send');
    Route::post('/partidas/{match}/resultado', [MatchController::class, 'submitResult'])->name('matches.result');
    Route::post('/partidas/{match}/disputa', [MatchController::class, 'reportDispute'])->name('matches.dispute');
});

// --- COMMUNITY & FORUM & CHAT ---
Route::get('/foro', [CommunityController::class, 'forumIndex'])->name('forum.index');
Route::get('/foro/categoria/{category:slug}', [CommunityController::class, 'forumCategory'])->name('forum.category');
Route::get('/foro/tema/{slug}', [CommunityController::class, 'showThread'])->name('forum.thread');

Route::middleware('auth')->group(function () {
    Route::get('/foro/categoria/{category:slug}/crear', [CommunityController::class, 'createThread'])->name('forum.thread.create');
    Route::post('/foro/categoria/{category:slug}/crear', [CommunityController::class, 'storeThread'])->name('forum.thread.store');
    Route::post('/foro/tema/{thread}/responder', [CommunityController::class, 'storePost'])->name('forum.post.store');
});

Route::get('/chat', [CommunityController::class, 'chatRoom'])->name('chat.room');
Route::get('/chat/messages', [CommunityController::class, 'getChatMessages'])->name('chat.messages.get');
Route::post('/chat/messages', [CommunityController::class, 'sendChatMessage'])->name('chat.messages.send')->middleware('auth');

// --- E-SPORTS SHOP & ORDERS ---
Route::get('/tienda', [ShopController::class, 'index'])->name('shop.index');
Route::get('/tienda/{slug}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/cesta', [ShopController::class, 'cart'])->name('shop.cart');
Route::post('/cesta/anadir/{product}', [ShopController::class, 'addToCart'])->name('shop.cart.add');
Route::put('/cesta/actualizar/{productId}', [ShopController::class, 'updateCart'])->name('shop.cart.update');
Route::delete('/cesta/eliminar/{productId}', [ShopController::class, 'removeFromCart'])->name('shop.cart.remove');
Route::post('/cesta/vaciar', [ShopController::class, 'clearCart'])->name('shop.cart.clear');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [ShopController::class, 'checkout'])->name('shop.checkout');
    Route::post('/checkout', [ShopController::class, 'processCheckout'])->name('shop.checkout.process');
    Route::get('/mis-pedidos', [ShopController::class, 'userOrders'])->name('orders.index');
    Route::get('/mis-pedidos/{orderNumber}', [ShopController::class, 'showOrder'])->name('orders.show');
});

// --- USER PROFILE & RGPD ---
Route::middleware('auth')->group(function () {
    Route::get('/perfil/editar', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil/editar', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/perfil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/perfil/eliminar-cuenta', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/jugador/{name}', [ProfileController::class, 'show'])->name('profile.show');

// --- REPORTS / MODERATION FLAGS ---
Route::post('/reportes', [ReportController::class, 'store'])->name('reports.store')->middleware('auth');

// --- ADMIN & MODERATOR PANEL ---
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Users
    Route::get('/usuarios', [AdminController::class, 'users'])->name('admin.users');
    Route::put('/usuarios/{user}/rol', [AdminController::class, 'updateUserRole'])->name('admin.users.role');
    Route::post('/usuarios/{user}/ban', [AdminController::class, 'toggleUserBan'])->name('admin.users.ban');
    Route::delete('/usuarios/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');

    // Tournaments
    Route::get('/torneos', [AdminController::class, 'tournaments'])->name('admin.tournaments');
    Route::get('/torneos/crear', [AdminController::class, 'createTournament'])->name('admin.tournaments.create');
    Route::post('/torneos/crear', [AdminController::class, 'storeTournament'])->name('admin.tournaments.store');
    Route::get('/torneos/{tournament}/editar', [AdminController::class, 'editTournament'])->name('admin.tournaments.edit');
    Route::put('/torneos/{tournament}', [AdminController::class, 'updateTournament'])->name('admin.tournaments.update');
    Route::post('/torneos/{tournament}/brackets', [AdminController::class, 'generateBracketsForTournament'])->name('admin.tournaments.brackets');
    Route::delete('/torneos/{tournament}', [AdminController::class, 'deleteTournament'])->name('admin.tournaments.delete');

    // Matches
    Route::get('/partidas', [AdminController::class, 'matches'])->name('admin.matches');
    Route::put('/partidas/{match}', [AdminController::class, 'updateMatch'])->name('admin.matches.update');

    // Shop & Orders
    Route::get('/pedidos', [AdminController::class, 'orders'])->name('admin.orders');
    Route::put('/pedidos/{order}/estado', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.status');
    Route::get('/productos', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/productos/crear', [AdminController::class, 'createProduct'])->name('admin.products.create');
    Route::post('/productos/crear', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::get('/productos/{product}/editar', [AdminController::class, 'editProduct'])->name('admin.products.edit');
    Route::put('/productos/{product}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/productos/{product}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');

    // Reports / Moderation
    Route::get('/reportes', [AdminController::class, 'reports'])->name('admin.reports');
    Route::post('/reportes/{report}/gestionar', [AdminController::class, 'handleReport'])->name('admin.reports.handle');

    // Ads & Banners
    Route::get('/banners', [AdminController::class, 'banners'])->name('admin.banners');
    Route::post('/banners', [AdminController::class, 'storeBanner'])->name('admin.banners.store');
    Route::put('/banners/{banner}', [AdminController::class, 'updateBanner'])->name('admin.banners.update');
});
