<?php

namespace Tests\Feature;

use App\Models\PhotographerBankAccount;
use App\Models\PhotographerCommission;
use App\Models\PhotographerSchedule;
use App\Models\Studio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhotographerStudioScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_only_sees_photographer_data_from_own_studio(): void
    {
        $studioA = Studio::factory()->create();
        $studioB = Studio::factory()->create();

        $adminA = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'studio_id' => $studioA->id,
        ]);

        $photographerA = User::factory()->create([
            'role' => 'photographer',
            'status' => 'active',
            'studio_id' => $studioA->id,
        ]);

        $photographerB = User::factory()->create([
            'role' => 'photographer',
            'status' => 'active',
            'studio_id' => $studioB->id,
        ]);

        foreach ([$photographerA, $photographerB] as $photographer) {
            PhotographerSchedule::create([
                'photographer_id' => $photographer->id,
                'schedule_date' => '2026-12-15',
                'start_time' => '09:00:00',
                'end_time' => '12:00:00',
                'status' => 'available',
            ]);

            PhotographerCommission::create([
                'photographer_id' => $photographer->id,
                'commission_rate' => 10,
                'effective_from' => '2026-01-01',
            ]);

            PhotographerBankAccount::create([
                'photographer_id' => $photographer->id,
                'bank_name' => 'BCA',
                'account_holder' => 'Test Photographer',
                'account_number' => '1234567890',
                'verification_status' => 'pending',
            ]);
        }

        $this->actingAs($adminA);

        $this->assertSame(1, PhotographerSchedule::count());
        $this->assertSame(1, PhotographerCommission::count());
        $this->assertSame(1, PhotographerBankAccount::count());
    }

    public function test_photographer_only_sees_own_data(): void
    {
        $studio = Studio::factory()->create();

        $photographerA = User::factory()->create([
            'role' => 'photographer',
            'status' => 'active',
            'studio_id' => $studio->id,
        ]);

        $photographerB = User::factory()->create([
            'role' => 'photographer',
            'status' => 'active',
            'studio_id' => $studio->id,
        ]);

        foreach ([$photographerA, $photographerB] as $photographer) {
            PhotographerSchedule::create([
                'photographer_id' => $photographer->id,
                'schedule_date' => '2026-12-15',
                'start_time' => '09:00:00',
                'end_time' => '12:00:00',
                'status' => 'available',
            ]);
        }

        $this->actingAs($photographerA);

        $this->assertSame(1, PhotographerSchedule::count());

        $this->assertSame(
            $photographerA->id,
            PhotographerSchedule::first()->photographer_id
        );
    }

    public function test_customer_cannot_see_photographer_data(): void
    {
        $studio = Studio::factory()->create();

        $photographer = User::factory()->create([
            'role' => 'photographer',
            'status' => 'active',
            'studio_id' => $studio->id,
        ]);

        $this->createPhotographerData($photographer);

        $customer = User::factory()->create([
            'role' => 'customer',
            'status' => 'active',
        ]);

        $this->actingAs($customer);

        $this->assertSame(0, PhotographerSchedule::count());
        $this->assertSame(0, PhotographerCommission::count());
        $this->assertSame(0, PhotographerBankAccount::count());
    }

    public function test_super_admin_can_see_data_from_all_studios(): void
    {
        $studioA = Studio::factory()->create();
        $studioB = Studio::factory()->create();

        $photographerA = User::factory()->create([
            'role' => 'photographer',
            'status' => 'active',
            'studio_id' => $studioA->id,
        ]);

        $photographerB = User::factory()->create([
            'role' => 'photographer',
            'status' => 'active',
            'studio_id' => $studioB->id,
        ]);

        $this->createPhotographerData($photographerA);
        $this->createPhotographerData($photographerB);

        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'status' => 'active',
            'studio_id' => null,
        ]);

        $this->actingAs($superAdmin);

        $this->assertSame(2, PhotographerSchedule::count());
        $this->assertSame(2, PhotographerCommission::count());
        $this->assertSame(2, PhotographerBankAccount::count());
    }

    public function test_guest_cannot_see_photographer_data(): void
    {
        $studio = Studio::factory()->create();

        $photographer = User::factory()->create([
            'role' => 'photographer',
            'status' => 'active',
            'studio_id' => $studio->id,
        ]);

        $this->createPhotographerData($photographer);

        auth()->logout();

        $this->assertSame(0, PhotographerSchedule::count());
        $this->assertSame(0, PhotographerCommission::count());
        $this->assertSame(0, PhotographerBankAccount::count());
    }

    public function test_admin_can_create_commission_for_photographer_in_own_studio(): void
    {
        $studio = Studio::factory()->create();

        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'studio_id' => $studio->id,
        ]);

        $photographer = User::factory()->create([
            'role' => 'photographer',
            'status' => 'active',
            'studio_id' => $studio->id,
        ]);

        $this->actingAs($admin);

        $response = $this->post(route('admin.commissions.store'), [
            'photographer_id' => $photographer->id,
            'commission_rate' => 10,
            'effective_from' => '2026-12-15',
            'effective_until' => null,
        ]);

        $response->assertRedirect(route('admin.commissions.index'));

        $this->assertDatabaseCount('photographer_commissions', 1);

        $commission = PhotographerCommission::withoutGlobalScopes()
            ->where('photographer_id', $photographer->id)
            ->first();

        $this->assertNotNull($commission);
        $this->assertSame('2026-12-15', $commission->effective_from->format('Y-m-d'));
    }

    public function test_admin_cannot_create_commission_for_photographer_from_another_studio(): void
    {
        $studioA = Studio::factory()->create();
        $studioB = Studio::factory()->create();

        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'studio_id' => $studioA->id,
        ]);

        $photographer = User::factory()->create([
            'role' => 'photographer',
            'status' => 'active',
            'studio_id' => $studioB->id,
        ]);

        $this->actingAs($admin);

        $response = $this->post(route('admin.commissions.store'), [
            'photographer_id' => $photographer->id,
            'commission_rate' => 10,
            'effective_from' => '2026-12-15',
            'effective_until' => null,
        ]);

        $response->assertSessionHasErrors('photographer_id');

        $this->assertDatabaseMissing('photographer_commissions', [
            'photographer_id' => $photographer->id,
            'effective_from' => '2026-12-15',
        ]);
    }

    private function createPhotographerData(User $photographer): void
    {
        PhotographerSchedule::create([
            'photographer_id' => $photographer->id,
            'schedule_date' => '2026-12-15',
            'start_time' => '09:00:00',
            'end_time' => '12:00:00',
            'status' => 'available',
        ]);

        PhotographerCommission::create([
            'photographer_id' => $photographer->id,
            'commission_rate' => 10,
            'effective_from' => '2026-01-01',
        ]);

        PhotographerBankAccount::create([
            'photographer_id' => $photographer->id,
            'bank_name' => 'BCA',
            'account_holder' => 'Test Photographer',
            'account_number' => '1234567890',
            'verification_status' => 'pending',
        ]);
    }
}
