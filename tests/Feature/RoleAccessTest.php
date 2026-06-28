<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_everything()
    {
        $admin = User::factory()->create();
        $admin->roles()->attach(1); // Admin

        $response = $this->actingAs($admin)->get('/admin/regions');
        $response->assertStatus(200);

        $response = $this->actingAs($admin)->get('/admin/households');
        $response->assertStatus(200);
    }

    public function test_viewer_cannot_create()
    {
        $viewer = User::factory()->create();
        $role = Role::where('title', 'Viewer')->first() ?? Role::create(['title' => 'Viewer']);
        $viewer->roles()->attach($role->id);

        $response = $this->actingAs($viewer)->get('/admin/regions/create');
        $response->assertForbidden();
    }

    public function test_unauthenticated_user_redirected()
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/login');
    }

    public function test_api_requires_sanctum_token()
    {
        $response = $this->getJson('/api/v1/hierarchy/regions');
        $response->assertStatus(401);
    }

    public function test_api_auth_token_works()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/hierarchy/regions');
        $response->assertStatus(200);
    }
}
