<?php

use App\Models\User;

test('login token authenticates the protected user endpoint', function () {
    $user = User::factory()->create();

    $loginResponse = $this->postJson('/api/users/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $loginResponse->assertOk();

    $this->withHeaders([
        'Authorization' => 'Bearer '.$loginResponse->json('token'),
    ])->getJson('/api/users')
        ->assertOk()
        ->assertJsonPath('id', $user->id);
});

test('registration token authenticates the protected user endpoint', function () {
    $registrationResponse = $this->postJson('/api/users/register', [
        'name' => 'New User',
        'email' => 'new-user@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $registrationResponse->assertOk();

    $this->withHeaders([
        'Authorization' => 'Bearer '.$registrationResponse->json('token'),
    ])->getJson('/api/users')
        ->assertOk()
        ->assertJsonPath('id', $registrationResponse->json('user.id'));
});
