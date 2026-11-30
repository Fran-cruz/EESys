<?php

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Webkul\Customer\Models\Customer;

uses(Tests\TestCase::class);

function mobileCustomer(array $overrides = []): Customer
{
    return Customer::factory()->create(array_merge([
        'email' => fake()->unique()->safeEmail(),
        'password' => Hash::make('secret123'),
        'channel_id' => 1,
        'status' => 1,
        'is_suspended' => 0,
    ], $overrides));
}

it('registers a mobile customer and returns a token', function () {
    $response = $this->postJson('/api/mobile/v1/register', [
        'first_name' => 'Ana',
        'last_name' => 'López',
        'email' => fake()->unique()->safeEmail(),
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
    ]);

    $response->assertCreated()->assertJsonStructure(['token', 'token_type', 'data']);
});

it('rejects invalid registration data', function () {
    $this->postJson('/api/mobile/v1/register', [
        'email' => 'not-an-email',
        'password' => 'short',
    ])->assertUnprocessable()->assertJsonValidationErrors(['first_name', 'last_name', 'email', 'password']);
});

it('logs in, reads the profile and logs out', function () {
    $customer = mobileCustomer();

    $login = $this->postJson('/api/mobile/v1/login', [
        'email' => $customer->email,
        'password' => 'secret123',
    ])->assertOk();

    $token = $login->json('token');
    $this->withHeader('Authorization', 'Bearer '.$token)
        ->getJson('/api/mobile/v1/me')
        ->assertOk()
        ->assertJsonPath('data.id', $customer->id);

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson('/api/mobile/v1/logout')
        ->assertOk();
});

it('rejects invalid and unavailable logins', function () {
    $customer = mobileCustomer(['is_suspended' => 1]);

    $this->postJson('/api/mobile/v1/login', [
        'email' => $customer->email,
        'password' => 'wrong-password',
    ])->assertStatus(422);

    $this->postJson('/api/mobile/v1/login', [
        'email' => $customer->email,
        'password' => 'secret123',
    ])->assertForbidden();
});

it('sends a password recovery link and rejects unknown emails', function () {
    Notification::fake();
    $customer = mobileCustomer();

    $this->postJson('/api/mobile/v1/forgot-password', [
        'email' => $customer->email,
    ])->assertOk()->assertJsonPath('message', 'El enlace de recuperación fue enviado.');

    $this->postJson('/api/mobile/v1/forgot-password', [
        'email' => 'missing@example.com',
    ])->assertStatus(422);
});
