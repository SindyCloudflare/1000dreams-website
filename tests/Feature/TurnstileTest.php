<?php

use App\Enums\Role;
use App\Filament\Hotel\Pages\Auth\Login;
use App\Models\User;
use App\Support\Turnstile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Config::set('turnstile.enabled', true);
    Config::set('turnstile.site_key', 'test-site-key');
    Config::set('turnstile.secret_key', 'test-secret-key');
});

test('turnstile rejects login when token is missing', function () {
    Http::fake();

    User::factory()->create(['role' => Role::Hotel, 'email' => 'user@example.com', 'password' => bcrypt('password')]);

    Livewire::test(Login::class)
        ->set('data.email', 'user@example.com')
        ->set('data.password', 'password')
        ->set('data.remember', false)
        ->call('authenticate')
        ->assertHasErrors('data.turnstile_response');
});

test('turnstile rejects login when cloudflare verification fails', function () {
    Http::fake([
        'challenges.cloudflare.com/*' => Http::response(['success' => false, 'error-codes' => ['invalid-input-response']], 200),
    ]);

    User::factory()->create(['role' => Role::Hotel, 'email' => 'user@example.com', 'password' => bcrypt('password')]);

    Livewire::test(Login::class)
        ->set('data.email', 'user@example.com')
        ->set('data.password', 'password')
        ->set('data.remember', false)
        ->set('data.turnstile_response', 'invalid-token')
        ->call('authenticate')
        ->assertHasErrors('data.turnstile_response');
});

test('turnstile resets token and widget after failed credentials', function () {
    Http::fake([
        'challenges.cloudflare.com/*' => Http::response(['success' => true], 200),
    ]);

    User::factory()->create(['role' => Role::Hotel, 'email' => 'user@example.com', 'password' => bcrypt('password')]);

    Livewire::test(Login::class)
        ->set('data.email', 'user@example.com')
        ->set('data.password', 'wrong-password')
        ->set('data.remember', false)
        ->set('data.turnstile_response', 'used-token')
        ->call('authenticate')
        ->assertHasErrors('data.email')
        ->assertSet('data.turnstile_response', null)
        ->assertDispatched('turnstile-reset');
});

test('turnstile resets token and widget after failed verification', function () {
    Http::fake([
        'challenges.cloudflare.com/*' => Http::response(['success' => false, 'error-codes' => ['timeout-or-duplicate']], 200),
    ]);

    Livewire::test(Login::class)
        ->set('data.email', 'user@example.com')
        ->set('data.password', 'password')
        ->set('data.remember', false)
        ->set('data.turnstile_response', 'stale-token')
        ->call('authenticate')
        ->assertHasErrors('data.turnstile_response')
        ->assertSet('data.turnstile_response', null)
        ->assertDispatched('turnstile-reset')
        ->assertSee('The security verification failed. Please try again.');
});

test('turnstile allows login when cloudflare verification succeeds', function () {
    Http::fake([
        'challenges.cloudflare.com/*' => Http::response(['success' => true], 200),
    ]);

    User::factory()->create(['role' => Role::Hotel, 'email' => 'user@example.com', 'password' => bcrypt('password')]);

    Livewire::test(Login::class)
        ->set('data.email', 'user@example.com')
        ->set('data.password', 'password')
        ->set('data.remember', false)
        ->set('data.turnstile_response', 'valid-token')
        ->call('authenticate')
        ->assertHasNoErrors();
});

test('turnstile is skipped when disabled', function () {
    Config::set('turnstile.enabled', false);

    Http::fake();

    User::factory()->create(['role' => Role::Hotel, 'email' => 'user@example.com', 'password' => bcrypt('password')]);

    Livewire::test(Login::class)
        ->set('data.email', 'user@example.com')
        ->set('data.password', 'password')
        ->set('data.remember', false)
        ->call('authenticate')
        ->assertHasNoErrors();
});

test('turnstile verify returns false when secret key is missing', function () {
    Config::set('turnstile.secret_key', null);

    expect(Turnstile::verify('some-token'))->toBeFalse();
});

test('turnstile verify returns true when disabled', function () {
    Config::set('turnstile.enabled', false);

    expect(Turnstile::verify(null))->toBeTrue();
});

test('turnstile verify calls cloudflare api and returns success', function () {
    Http::fake([
        'challenges.cloudflare.com/*' => Http::response(['success' => true], 200),
    ]);

    Config::set('turnstile.secret_key', 'test-secret');

    expect(Turnstile::verify('test-token'))->toBeTrue();
});

test('turnstile verify returns false when cloudflare api returns failure', function () {
    Http::fake([
        'challenges.cloudflare.com/*' => Http::response(['success' => false], 200),
    ]);

    Config::set('turnstile.secret_key', 'test-secret');

    expect(Turnstile::verify('test-token'))->toBeFalse();
});
