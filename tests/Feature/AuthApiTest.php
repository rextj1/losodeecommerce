<?php

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Support\Facades\Hash;

test('vendor can register and receive token', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'device_name' => 'test-device',
    ]);

    $response->assertCreated()
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'token',
                'user' => ['id', 'name', 'email'],
            ],
        ]);

    $user = User::where('email', 'john@example.com')->first();
    
    $this->assertDatabaseHas('vendors', [
        'user_id' => $user->id,
        'name' => 'John Doe', 
    ]);
});

test('vendor can login and receive token', function () {
    $user = User::factory()->create([
        'password' => Hash::make('password123'),
    ]);
    
    Vendor::create([
        'user_id' => $user->id,
        'name' => $user->name,
    ]);

    $response = $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'password123',
    ]);

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'token',
                'user' => ['id', 'name', 'email'],
            ],
        ]);
});