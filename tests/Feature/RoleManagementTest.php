<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_roles_cannot_access_or_update_role_management(): void
    {
        $target = User::factory()->create(['role' => 'dosen', 'is_active' => true]);

        foreach (['dosen', 'verifikator', 'pimpinan'] as $role) {
            $actor = User::factory()->create(['role' => $role, 'is_active' => true]);

            $this->actingAs($actor)
                ->get(route('admin.roles.index'))
                ->assertStatus(403);

            $this->actingAs($actor)
                ->put(route('admin.roles.update', $target), ['roles' => ['dosen', 'pimpinan']])
                ->assertStatus(403);
        }
    }

    public function test_admin_can_assign_multiple_roles_to_dosen_as_kepala_lppm(): void
    {
        $admin = User::factory()->create(['role' => 'admin_lppm', 'is_active' => true]);
        $dosen = User::factory()->create(['role' => 'dosen', 'is_active' => true]);

        $response = $this->actingAs($admin)
            ->put(route('admin.roles.update', $dosen), [
                'roles' => ['dosen', 'pimpinan'],
            ]);

        $response->assertRedirect(route('admin.roles.index'));
        $response->assertSessionHas('success');

        $dosen->refresh();
        $this->assertTrue($dosen->isDosen());
        $this->assertTrue($dosen->isPimpinan());
        $this->assertFalse($dosen->isAdminLppm());
        $this->assertSame('pimpinan', $dosen->role);
        $this->assertEqualsCanonicalizing(['dosen', 'pimpinan'], $dosen->roleSlugs());
    }

    public function test_multi_role_kepala_lppm_can_access_both_dosen_and_pimpinan_routes(): void
    {
        $kepalaLppm = User::factory()->create(['role' => 'dosen', 'is_active' => true]);
        $kepalaLppm->syncRoles(['dosen', 'pimpinan']);

        $this->actingAs($kepalaLppm)->get(route('dashboard'))->assertStatus(200);
        $this->actingAs($kepalaLppm)->get(route('dosen.publications.index'))->assertStatus(200);
        $this->actingAs($kepalaLppm)->get(route('dosen.ipr.index'))->assertStatus(200);
        $this->actingAs($kepalaLppm)->get(route('reports.iku'))->assertStatus(200);
        $this->actingAs($kepalaLppm)->get(route('reports.summary'))->assertStatus(200);
        $this->actingAs($kepalaLppm)->get(route('admin.roles.index'))->assertStatus(403);
    }

    public function test_admin_cannot_revoke_own_admin_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin_lppm', 'is_active' => true]);

        $response = $this->actingAs($admin)
            ->put(route('admin.roles.update', $admin), [
                'roles' => ['dosen'],
            ]);

        $response->assertRedirect(route('admin.roles.index'));
        $response->assertSessionHasErrors('roles');

        $admin->refresh();
        $this->assertTrue($admin->isAdminLppm());
    }

    public function test_admin_role_update_requires_at_least_one_valid_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin_lppm', 'is_active' => true]);
        $user = User::factory()->create(['role' => 'dosen', 'is_active' => true]);

        $this->actingAs($admin)
            ->put(route('admin.roles.update', $user), ['roles' => []])
            ->assertSessionHasErrors('roles');

        $this->actingAs($admin)
            ->put(route('admin.roles.update', $user), ['roles' => ['invalid_role']])
            ->assertSessionHasErrors('roles.0');
    }
}
