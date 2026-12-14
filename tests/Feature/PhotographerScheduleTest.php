<?php

namespace Tests\Feature;

use App\Models\PhotographerSchedule;
use App\Models\Studio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhotographerScheduleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat akun fotografer dengan studio aktif.
     */
    private function createPhotographer(): User
    {
        $studio = Studio::factory()->create();

        return User::factory()->create([
            'role' => 'photographer',
            'status' => 'active',
            'studio_id' => $studio->id,
        ]);
    }

    /**
     * Fotografer berhasil menambahkan jadwal.
     */
    public function test_photographer_can_create_schedule(): void
    {
        $photographer = $this->createPhotographer();

        $this->actingAs($photographer)
            ->post(route('photographer.schedules.store'), [
                'schedule_date' => now()->addDay()->toDateString(),
                'start_time' => '09:00',
                'end_time' => '11:00',
            ])
            ->assertRedirect(route('photographer.schedules.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('photographer_schedules', [
            'photographer_id' => $photographer->id,
            'start_time' => '09:00',
            'end_time' => '11:00',
            'status' => 'available',
        ]);
    }

    /**
     * Sistem menolak jadwal yang bertabrakan.
     */
    public function test_photographer_cannot_create_overlapping_schedule(): void
    {
        $photographer = $this->createPhotographer();

        $date = now()->addDay()->toDateString();

        $this->actingAs($photographer);

        PhotographerSchedule::create([
            'photographer_id' => $photographer->id,
            'schedule_date' => $date,
            'start_time' => '09:00',
            'end_time' => '11:00',
            'status' => 'available',
        ]);

        $this->post(route('photographer.schedules.store'), [
            'schedule_date' => $date,
            'start_time' => '10:00',
            'end_time' => '12:00',
        ])
            ->assertSessionHasErrors('start_time');

        $this->assertDatabaseCount('photographer_schedules', 1);
    }

    /**
     * Fotografer berhasil menghapus jadwal miliknya.
     */
    public function test_photographer_can_delete_own_schedule(): void
    {
        $photographer = $this->createPhotographer();

        $this->actingAs($photographer);

        $schedule = PhotographerSchedule::create([
            'photographer_id' => $photographer->id,
            'schedule_date' => now()->addDay()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '11:00',
            'status' => 'available',
        ]);

        $this->delete(route('photographer.schedules.destroy', $schedule))
            ->assertRedirect(route('photographer.schedules.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('photographer_schedules', [
            'id' => $schedule->id,
        ]);
    }

    /**
     * Fotografer tidak dapat menghapus jadwal fotografer lain.
     */
    public function test_photographer_cannot_delete_another_photographers_schedule(): void
    {
        $photographer1 = $this->createPhotographer();
        $photographer2 = $this->createPhotographer();

        $schedule = PhotographerSchedule::withoutGlobalScopes()->create([
            'photographer_id' => $photographer2->id,
            'schedule_date' => now()->addDay()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '11:00',
            'status' => 'available',
        ]);

        $this->actingAs($photographer1)
            ->delete(route('photographer.schedules.destroy', $schedule))
            ->assertNotFound();

        $this->assertDatabaseHas('photographer_schedules', [
            'id' => $schedule->id,
        ]);
    }
}
