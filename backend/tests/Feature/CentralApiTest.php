<?php

namespace Tests\Feature;

use App\Models\CentralUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CentralApiTest extends TestCase
{
    use RefreshDatabase; // Cannot use RefreshDatabase easily with multi-db without careful config

    public function test_super_admin_can_login()
    {
        // Setup
        $user = CentralUser::create([
            'name' => 'Super Admin',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
        ]);

        // Act
        $response = $this->postJson('/api/super/login', [
            'email' => 'admin@admin.com',
            'password' => 'password',
        ]);

        // Assert
        $response->assertStatus(200)
            ->assertJsonStructure(['token']);
    }

    public function test_super_admin_can_create_tenant()
    {
        // Setup
        $user = CentralUser::where('email', 'admin@admin.com')->first();
        if (!$user) {
             $user = CentralUser::create([
                'name' => 'Super Admin',
                'email' => 'admin@admin.com',
                'password' => bcrypt('password'),
            ]);
        }
        $token = $user->createToken('test')->plainTextToken;

        $tenantId = 'test' . time();

        // Act
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/super/tenants', [
                'id' => $tenantId,
                'domain' => $tenantId . '.localhost',
                'email' => 'tenant@test.com'
            ]);

        // Assert
        $response->assertStatus(201);
        $this->assertDatabaseHas('tenants', ['id' => $tenantId]);
        $this->assertDatabaseHas('domains', ['domain' => $tenantId . '.localhost']);

        // Cleanup (Manual since RefreshDatabase is tricky here)
        DB::table('domains')->where('tenant_id', $tenantId)->delete();
        DB::table('tenants')->where('id', $tenantId)->delete();
    }
}
