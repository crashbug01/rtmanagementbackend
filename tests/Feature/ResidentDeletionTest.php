<?php

namespace Tests\Feature;

use App\Models\House;
use App\Models\HouseHistory;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ResidentDeletionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Sanctum::actingAs(User::factory()->create());
    }

    private function resident(): Resident
    {
        Storage::disk('public')->put('ktp/test.jpg', 'x');

        return Resident::create([
            'nama_lengkap' => 'Warga Uji',
            'foto_ktp' => 'ktp/test.jpg',
            'status_penghuni' => 'tetap',
            'nomor_telepon' => '0800000000',
            'sudah_menikah' => false,
        ]);
    }

    public function test_resident_without_records_is_deleted_with_photo(): void
    {
        $resident = $this->resident();

        $this->deleteJson("/api/residents/{$resident->id}")->assertOk();

        $this->assertDatabaseMissing('residents', ['id' => $resident->id]);
        Storage::disk('public')->assertMissing('ktp/test.jpg');
    }

    public function test_resident_with_history_is_kept(): void
    {
        $resident = $this->resident();
        $house = House::create(['kode_rumah' => 'T-01']);
        HouseHistory::create([
            'house_id' => $house->id,
            'resident_id' => $resident->id,
            'tanggal_mulai' => '2026-01-01',
        ]);

        $this->deleteJson("/api/residents/{$resident->id}")->assertStatus(409);

        $this->assertDatabaseHas('residents', ['id' => $resident->id]);
        Storage::disk('public')->assertExists('ktp/test.jpg');
    }
}
