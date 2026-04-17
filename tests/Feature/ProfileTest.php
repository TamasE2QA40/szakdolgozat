<?php
/*
    * This file is part of the AutoSzerviz CRM application.
    *
    * (c) 2024 AutoSzerviz Kft. <
*/
use App\Models\User;

test('approved user can access profile page', function () {
    $user = User::factory()->create([
        'status' => 'pending',
        ]); 
    $admin = User::factory()->create(['role' => 'admin']);    

    
    $this->actingAs($admin)
        ->post('/admin/users/' . $user->id . '/approve', [
            'status' => 'active', 
        ]);

   
    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'status' => 'active'
    ]);  
    $user->refresh();
    
    $response = $this->actingAs($user)
        ->get('/profile');

    $response->assertOk();
});

test('profile information can be updated', function () {
    $user = User::factory()->create([
        'status' => 'pending',
        ]); 
    $admin = User::factory()->create(['role' => 'admin']);    

    
    $this->actingAs($admin)
        ->post('/admin/users/' . $user->id . '/approve', [
            'status' => 'active', 
        ]);

   
    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'status' => 'active'
    ]);  
    $user->refresh();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('Test User', $user->name);
    $this->assertSame('test@example.com', $user->email);
    $this->assertNull($user->email_verified_at);
});

test('email verification status is unchanged when the email address is unchanged', function () {
     $user = User::factory()->create([
        'status' => 'pending',
        ]); 
    $admin = User::factory()->create(['role' => 'admin']);    

    
    $this->actingAs($admin)
        ->post('/admin/users/' . $user->id . '/approve', [
            'status' => 'active', 
        ]);

   
    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'status' => 'active'
    ]);  
    $user->refresh();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertNotNull($user->refresh()->email_verified_at);
});

test('user can delete their account', function () {
    $user = User::factory()->create([
        'status' => 'pending',
        ]); 
    $admin = User::factory()->create(['role' => 'admin']);    

    
    $this->actingAs($admin)
        ->post('/admin/users/' . $user->id . '/approve', [
            'status' => 'active', 
        ]);

   
    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'status' => 'active'
    ]);  
    $user->refresh();

    $response = $this
        ->actingAs($user)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create([
        'status' => 'pending',
        ]); 
    $admin = User::factory()->create(['role' => 'admin']);    

    
    $this->actingAs($admin)
        ->post('/admin/users/' . $user->id . '/approve', [
            'status' => 'active', 
        ]);

   
    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'status' => 'active'
    ]);  
    $user->refresh();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect('/profile');

    $this->assertNotNull($user->fresh());
});
