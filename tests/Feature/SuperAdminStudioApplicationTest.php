<?php

namespace Tests\Feature;

use App\Models\Studio;
use App\Models\StudioApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class SuperAdminStudioApplicationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat akun Super Admin untuk pengujian.
     */
    private function makeSuperAdmin(): User
    {
        return User::factory()->create([
            'role' => 'super_admin',
            'status' => 'active',
            'studio_id' => null,
        ]);
    }

    /**
     * Membuat data pengajuan studio untuk pengujian.
     */
    private function makeStudioApplication(array $attributes = []): StudioApplication
    {
        return StudioApplication::create(array_merge([
            'name' => 'Studio Fotografi Test',
            'city' => 'Madiun',
            'pj_name' => 'Pemilik Studio',
            'email' => Str::lower(Str::random(10)) . '@example.com',
            'whatsapp' => '081234567890',
            'categories' => ['Wedding', 'Portrait'],
            'description' => 'Studio fotografi untuk pengujian.',
            'portfolio' => [],
            'status' => 'pending',
        ], $attributes));
    }

    /**
     * Super Admin dapat melihat daftar pengajuan studio.
     */
    public function test_super_admin_can_view_studio_applications(): void
    {
        $superAdmin = $this->makeSuperAdmin();

        $application = $this->makeStudioApplication();

        $response = $this->actingAs($superAdmin)
            ->get(route('super.applications.index'));

        $response->assertOk();
        $response->assertSee($application->name);
        $response->assertSee($application->email);
    }

    /**
     * Super Admin dapat menyetujui pengajuan
     * dan membuat studio beserta akun admin.
     */
    public function test_super_admin_can_approve_studio_application(): void
    {
        $superAdmin = $this->makeSuperAdmin();

        $application = $this->makeStudioApplication();

        $response = $this->actingAs($superAdmin)
            ->post(route('super.applications.approve', $application));

        $response->assertRedirect();
        $response->assertSessionHas('credentials');

        $application->refresh();

        $this->assertSame('approved', $application->status);
        $this->assertNotNull($application->studio_id);

        $studio = Studio::findOrFail($application->studio_id);

        $this->assertSame($application->name, $studio->name);
        $this->assertSame('active', $studio->status);

        $admin = User::where('email', $application->email)->first();

        $this->assertNotNull($admin);
        $this->assertSame('admin', $admin->role);
        $this->assertSame('active', $admin->status);
        $this->assertSame($studio->id, $admin->studio_id);
        $this->assertNotNull($admin->email_verified_at);
    }

    /**
     * Pengajuan tidak dapat disetujui jika email
     * sudah digunakan oleh akun lain.
     */
    public function test_super_admin_cannot_approve_application_with_existing_email(): void
    {
        $superAdmin = $this->makeSuperAdmin();

        $existingUser = User::factory()->create();

        $application = $this->makeStudioApplication([
            'email' => $existingUser->email,
        ]);

        $response = $this->actingAs($superAdmin)
            ->post(route('super.applications.approve', $application));

        $response->assertRedirect();
        $response->assertSessionHasErrors('application');

        $this->assertDatabaseHas('studio_applications', [
            'id' => $application->id,
            'status' => 'pending',
        ]);

        $this->assertDatabaseMissing('studios', [
            'name' => $application->name,
        ]);
    }

    /**
     * Super Admin dapat menolak pengajuan dengan alasan.
     */
    public function test_super_admin_can_reject_studio_application(): void
    {
        $superAdmin = $this->makeSuperAdmin();

        $application = $this->makeStudioApplication();

        $response = $this->actingAs($superAdmin)
            ->post(route('super.applications.reject', $application), [
                'reason' => 'Dokumen pengajuan belum lengkap.',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('studio_applications', [
            'id' => $application->id,
            'status' => 'rejected',
            'rejection_reason' => 'Dokumen pengajuan belum lengkap.',
            'reviewed_by' => $superAdmin->id,
        ]);
    }

    /**
     * Pengajuan yang sudah ditinjau tidak dapat diproses kembali.
     */
    public function test_super_admin_cannot_process_already_reviewed_application(): void
    {
        $superAdmin = $this->makeSuperAdmin();

        $application = $this->makeStudioApplication([
            'status' => 'rejected',
            'rejection_reason' => 'Dokumen belum lengkap.',
            'reviewed_by' => $superAdmin->id,
        ]);

        $response = $this->actingAs($superAdmin)
            ->post(route('super.applications.approve', $application));

        $response->assertRedirect();
        $response->assertSessionHasErrors('application');

        $this->assertDatabaseHas('studio_applications', [
            'id' => $application->id,
            'status' => 'rejected',
        ]);
    }

    /**
     * Super Admin dapat mereset password admin studio
     * yang pengajuannya sudah disetujui.
     */
    public function test_super_admin_can_reset_approved_studio_admin_password(): void
    {
        $superAdmin = $this->makeSuperAdmin();

        $studio = Studio::factory()->create([
            'status' => 'active',
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'studio_id' => $studio->id,
        ]);

        $application = $this->makeStudioApplication([
            'email' => $admin->email,
            'status' => 'approved',
            'studio_id' => $studio->id,
        ]);

        $response = $this->actingAs($superAdmin)
            ->post(route('super.applications.reset-password', $application));

        $response->assertRedirect();
        $response->assertSessionHas('credentials');

        $credentials = $response->getSession()->get('credentials');

        $this->assertNotEmpty($credentials['password']);

        $admin->refresh();

        $this->assertTrue(
            Hash::check($credentials['password'], $admin->password)
        );
    }
}
