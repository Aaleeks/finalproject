<?php

use App\Models\Product;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('users can register with gdpr consent', function () {
    $response = $this->post('/register', [
        'name' => 'GamerTest',
        'email' => 'gamertest@esportshub.test',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'riot_id' => 'Gamer#123',
        'steam_id' => 'gamertest',
        'gdpr_consent' => '1',
    ]);

    $response->assertRedirect(route('home'));
    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'email' => 'gamertest@esportshub.test',
        'name' => 'GamerTest',
    ]);
});

test('registration fails without gdpr consent', function () {
    $response = $this->post('/register', [
        'name' => 'NoConsentUser',
        'email' => 'noconsent@esportshub.test',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertSessionHasErrors('gdpr_consent');
    $this->assertGuest();
});

test('banned user cannot login', function () {
    $user = User::factory()->create([
        'email' => 'banned@test.com',
        'password' => Hash::make('password'),
        'is_banned' => true,
        'ban_reason' => 'Uso de hacks',
    ]);

    $response = $this->post('/login', [
        'email' => 'banned@test.com',
        'password' => 'password',
    ]);

    $this->assertGuest();
    $response->assertSessionHasErrors('email');
});

test('user can delete account under gdpr', function () {
    $user = User::factory()->create([
        'password' => Hash::make('password123'),
    ]);

    $response = $this->actingAs($user)->delete('/perfil/eliminar-cuenta', [
        'password' => 'password123',
    ]);

    $response->assertRedirect(route('home'));
    $this->assertGuest();
    $this->assertDatabaseMissing('users', ['id' => $user->id]);
});

test('user can join tournament', function () {
    $user = User::factory()->create();
    $tournament = Tournament::create([
        'title' => 'Valorant Test Cup',
        'slug' => 'valorant-test-cup',
        'game' => 'Valorant',
        'max_participants' => 8,
        'start_date' => now()->addDays(2),
        'status' => 'open',
    ]);

    $response = $this->actingAs($user)->post(route('tournaments.join', $tournament->slug));

    $response->assertSessionHas('success');
    $this->assertDatabaseHas('tournament_participants', [
        'tournament_id' => $tournament->id,
        'user_id' => $user->id,
    ]);
});

test('user can add to cart and checkout in shop', function () {
    $user = User::factory()->create();
    $product = Product::create([
        'name' => 'Camiseta Pro',
        'slug' => 'camiseta-pro',
        'price' => 30.00,
        'stock' => 10,
        'category' => 'merchandise',
        'is_active' => true,
    ]);

    // Add to cart
    $this->actingAs($user)->post(route('shop.cart.add', $product), ['quantity' => 2]);

    // Checkout
    $response = $this->actingAs($user)->post(route('shop.checkout.process'), [
        'shipping_name' => 'Juan Pérez',
        'shipping_email' => 'juan@test.com',
        'shipping_address' => 'Calle Mayor 1',
        'shipping_city' => 'Valencia',
        'shipping_postal_code' => '46001',
        'shipping_country' => 'España',
        'payment_method' => 'test_card',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('orders', [
        'user_id' => $user->id,
        'shipping_name' => 'Juan Pérez',
        'payment_status' => 'paid',
    ]);
});

test('regular user cannot access admin dashboard', function () {
    $regularUser = User::factory()->create(['role' => 'user']);

    $response = $this->actingAs($regularUser)->get('/admin');

    $response->assertStatus(403);
});

test('admin can access admin panel and manage users', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $player = User::factory()->create(['role' => 'user']);

    $response = $this->actingAs($admin)->get('/admin');
    $response->assertStatus(200);

    // Admin can ban user
    $banResponse = $this->actingAs($admin)->post(route('admin.users.ban', $player->id), [
        'ban_reason' => 'Conducta antideportiva',
    ]);

    $banResponse->assertSessionHas('success');
    expect($player->fresh()->is_banned)->toBeTrue();
});
