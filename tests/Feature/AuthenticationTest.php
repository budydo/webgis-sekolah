<?php

use App\Models\User;

test('super user can login', function () {
    $superUser = User::factory()->superUser()->create([
        'email' => 'super@test.local',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->post('/login', [
        'email' => 'super@test.local',
        'password' => 'password123',
    ]);

    $response->assertRedirect('/dashboard');
});

test('staff user can login', function () {
    $staffUser = User::factory()->staff()->create([
        'email' => 'staff@test.local',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->post('/login', [
        'email' => 'staff@test.local',
        'password' => 'password123',
    ]);

    $response->assertRedirect('/dashboard');
});

test('invalid credentials show error', function () {
    User::factory()->superUser()->create([
        'email' => 'test@test.local',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->post('/login', [
        'email' => 'test@test.local',
        'password' => 'wrongpassword',
    ]);

    $response->assertSessionHasErrors('email');
});

test('unauthenticated user redirected to login', function () {
    $response = $this->get('/dashboard');
    $response->assertRedirect('/login');
});

test('authenticated user can access dashboard', function () {
    $user = User::factory()->superUser()->create([
        'email' => 'auth@test.local',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->actingAs($user)->get('/dashboard');
    $response->assertOk();
});

test('staff cannot access register page', function () {
    $staff = User::factory()->staff()->create([
        'email' => 'staffonly@test.local',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->actingAs($staff)->get('/register');
    $response->assertRedirect('/dashboard');
    $response->assertSessionHas('error');
});

test('super user can access register page', function () {
    $super = User::factory()->superUser()->create([
        'email' => 'supervonly@test.local',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->actingAs($super)->get('/register');
    $response->assertOk();
});

test('super user can register new staff user', function () {
    $super = User::factory()->superUser()->create([
        'email' => 'superreg@test.local',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->actingAs($super)->post('/register', [
        'name' => 'New Staff User',
        'email' => 'newstaff@webgis.local',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'staff',
    ]);

    $response->assertRedirect('/dashboard');
    $this->assertDatabaseHas('users', [
        'email' => 'newstaff@webgis.local',
        'role' => 'staff',
    ]);
});

test('staff cannot register new user', function () {
    $staff = User::factory()->staff()->create([
        'email' => 'staffnoreg@test.local',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->actingAs($staff)->post('/register', [
        'name' => 'Another User',
        'email' => 'another@webgis.local',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'staff',
    ]);

    $response->assertRedirect('/dashboard');
    $this->assertDatabaseMissing('users', [
        'email' => 'another@webgis.local',
    ]);
});

test('logout clears session', function () {
    $user = User::factory()->superUser()->create([
        'email' => 'logout@test.local',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->actingAs($user)->post('/logout');
    $response->assertRedirect('/login');
    $this->assertGuest();
});

test('duplicate email validation', function () {
    $user = User::factory()->superUser()->create([
        'email' => 'dup@test.local',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->actingAs($user)->post('/register', [
        'name' => 'Duplicate Email Test',
        'email' => 'dup@test.local',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'staff',
    ]);

    $response->assertSessionHasErrors('email');
});

test('password confirmation validation', function () {
    $user = User::factory()->superUser()->create([
        'email' => 'passcheck@test.local',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->actingAs($user)->post('/register', [
        'name' => 'Password Mismatch Test',
        'email' => 'mismatch@webgis.local',
        'password' => 'password123',
        'password_confirmation' => 'different',
        'role' => 'staff',
    ]);

    $response->assertSessionHasErrors('password');
});
