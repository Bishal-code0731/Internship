<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;

class ExampleTest extends TestCase
{
   public function test_the_application_returns_a_successful_response()
{
    // Test unauthenticated access (expect redirect)
    $response = $this->get('/');
    $response->assertRedirect('/login');  // This is correct for unauthenticated
    
    // Test authenticated access
    $user = User::factory()->create();
    $response = $this->actingAs($user)->get('/home'); // Change to your authenticated route
    $response->assertOk();
}
}