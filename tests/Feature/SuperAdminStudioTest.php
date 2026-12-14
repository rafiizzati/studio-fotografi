<?php

namespace Tests\Feature;

use App\Models\Studio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminStudioTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat akun Super Admin.
     */
    private function createSuperAdmin(): User
    {
        return User::factory()->create([
            'role' => 'super_admin',
            'status' => 'active',
            'studio_id' => null,
        ]);
    }

    /**
     * Super Admin dapat melihat daftar studio.
     */
    public function test_super_admin_can_view_studio_list(): void
    {
        $superAdmin = $this->createSuperAdmin();

        Studio::factory()->count(3)->create();

        $this->actingAs($superAdmin)
            ->get(route('super.studios.index'))
            ->assertOk()
            ->assertViewIs('super.studios')
            ->assertViewHas('studios');
    }

    /**
     * Super Admin dapat melihat detail studio.
     */
    public function test_super_admin_can_view_studio_detail(): void
    {
        $superAdmin = $this->createSuperAdmin();

        $studio = Studio::factory()->create();

        $this->actingAs($superAdmin)
            ->get(route('super.studios.show', $studio))
            ->assertOk()
            ->assertViewIs('super.studio-show')
            ->assertViewHas('studio');
    }

    /**
     * Super Admin dapat menonaktifkan studio.
     */
    public function test_super_admin_can_deactivate_studio(): void
    {
        $superAdmin = $this->createSuperAdmin();

        $studio = Studio::factory()->create([
            'status' => 'active',
        ]);

        $this->actingAs($superAdmin)
            ->from(route('super.studios.index'))
            ->patch(route('super.studios.toggle', $studio))
            ->assertRedirect(route('super.studios.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('studios', [
            'id' => $studio->id,
            'status' => 'inactive',
        ]);
    }

    /**
     * Super Admin dapat mengaktifkan kembali studio.
     */
    public function test_super_admin_can_activate_studio(): void
    {
        $superAdmin = $this->createSuperAdmin();

        $studio = Studio::factory()->create([
            'status' => 'inactive',
        ]);

        $this->actingAs($superAdmin)
            ->from(route('super.studios.index'))
            ->patch(route('super.studios.toggle', $studio))
            ->assertRedirect(route('super.studios.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('studios', [
            'id' => $studio->id,
            'status' => 'active',
        ]);
    }

    /**
     * Admin studio tidak dapat mengakses halaman Super Admin.
     */
    public function test_regular_admin_cannot_access_super_admin_pages(): void
    {
        $studio = Studio::factory()->create();

        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'studio_id' => $studio->id,
        ]);

        $this->actingAs($admin)
            ->get(route('super.studios.index'))
            ->assertForbidden();
    }
}
