<?php

namespace Tests\Feature;

use App\Models\PhotographerBankAccount;
use App\Models\Studio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class PhotographerBankAccountPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_verify_bank_account_from_own_studio(): void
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

        $bankAccount = $this->createBankAccount($photographer);

        $this->assertTrue(
            Gate::forUser($admin)->allows('verify', $bankAccount)
        );
    }

    public function test_admin_cannot_verify_bank_account_from_another_studio(): void
    {
        $studioA = Studio::factory()->create();
        $studioB = Studio::factory()->create();

        $adminA = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'studio_id' => $studioA->id,
        ]);

        $photographerB = User::factory()->create([
            'role' => 'photographer',
            'status' => 'active',
            'studio_id' => $studioB->id,
        ]);

        $bankAccount = $this->createBankAccount($photographerB);

        $this->assertFalse(
            Gate::forUser($adminA)->allows('verify', $bankAccount)
        );
    }

    public function test_customer_cannot_verify_bank_account(): void
    {
        $studio = Studio::factory()->create();

        $customer = User::factory()->create([
            'role' => 'customer',
            'status' => 'active',
        ]);

        $photographer = User::factory()->create([
            'role' => 'photographer',
            'status' => 'active',
            'studio_id' => $studio->id,
        ]);

        $bankAccount = $this->createBankAccount($photographer);

        $this->assertFalse(
            Gate::forUser($customer)->allows('verify', $bankAccount)
        );
    }

    private function createBankAccount(User $photographer): PhotographerBankAccount
    {
        return PhotographerBankAccount::create([
            'photographer_id' => $photographer->id,
            'bank_name' => 'BCA',
            'account_holder' => 'Test Photographer',
            'account_number' => '1234567890',
            'verification_status' => 'pending',
        ]);
    }
}
