<?php

namespace Tests\Feature;

use App\Models\DataSawah;
use App\Models\User;
use Database\Seeders\AgridataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgridataMigrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AgridataSeeder::class);
    }

    public function test_dashboard_displays_seeded_metrics(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('8 Petak Sawah');
        $response->assertSee('74.10 Ha');
    }

    public function test_api_joined_returns_all_relations(): void
    {
        $response = $this->getJson('/api/joined');

        $response->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('is_err', false)
            ->assertJsonCount(8, 'data')
            ->assertJsonPath('data.0.id', 'SW-001')
            ->assertJsonPath('data.0.pemilikData.nama', 'H. Sukarna')
            ->assertJsonPath('data.0.kabupatenData.nama', 'Kabupaten Karawang');
    }

    public function test_admin_routes_enforce_authentication_and_roles(): void
    {
        $this->get('/admin')->assertRedirect('/login');

        $viewer = User::where('username', 'joko')->firstOrFail();
        $this->actingAs($viewer)->get('/admin')->assertForbidden();

        $admin = User::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/account_manager')->assertOk();
    }

    public function test_admin_can_create_and_delete_sawah_with_auto_id(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->post('/admin/sawah', [
            'nomor_persil' => 'PRS-9999',
            'pemilik_id' => 'PMK-001',
            'wilayah_id' => 'WIL-01',
            'status_lahan_id' => 'ST-02',
            'luas_hektar' => 5.25,
            'jenis_sawah' => 'Tadah Hujan',
            'latitude' => -6.35,
            'longitude' => 107.31,
        ]);

        $response->assertRedirect('/admin');
        $this->assertDatabaseHas('data_sawah', [
            'id' => 'SW-009',
            'nomor_persil' => 'PRS-9999',
        ]);

        $sawah = DataSawah::findOrFail('SW-009');
        $this->actingAs($admin)->delete("/admin/sawah/{$sawah->id}")
            ->assertRedirect('/admin');

        $this->assertDatabaseMissing('data_sawah', ['id' => 'SW-009']);
    }

    public function test_api_resource_index_returns_data_sawah(): void
    {
        $this->getJson('/api/data_sawah')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonCount(8, 'data');
    }
}
