<?php

namespace Tests\Feature;

use App\Models\Medicine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_admin_area(): void
    {
        $medicine = Medicine::factory()->create();

        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/admin/obat')->assertRedirect(route('login'));
        $this->get('/admin/obat/create')->assertRedirect(route('login'));
        $this->post('/admin/obat', [])->assertRedirect(route('login'));
        $this->delete('/admin/obat/'.$medicine->id)->assertRedirect(route('login'));
        $this->get('/admin/kategori')->assertRedirect(route('login'));
    }

    public function test_regular_users_cannot_access_admin_area(): void
    {
        $user = User::factory()->create();
        $medicine = Medicine::factory()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/obat')->assertForbidden();
        $this->actingAs($user)->get('/admin/obat/create')->assertForbidden();
        $this->actingAs($user)->get('/admin/kategori')->assertForbidden();
        $this->actingAs($user)->post('/admin/obat', [])->assertForbidden();
        $this->actingAs($user)->put('/admin/obat/'.$medicine->id, [])->assertForbidden();
        $this->actingAs($user)->delete('/admin/obat/'.$medicine->id)->assertForbidden();

        $this->assertDatabaseHas('medicines', ['id' => $medicine->id]);
    }

    public function test_admin_can_open_admin_pages(): void
    {
        $admin = User::factory()->admin()->create();
        $medicine = Medicine::factory()->create();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/obat')->assertOk()->assertSee($medicine->name);
        $this->actingAs($admin)->get('/admin/obat/create')->assertOk();
        $this->actingAs($admin)->get('/admin/obat/'.$medicine->id.'/edit')->assertOk();
        $this->actingAs($admin)->get('/admin/kategori')->assertOk();
    }

    public function test_deleting_via_get_is_not_possible(): void
    {
        $admin = User::factory()->admin()->create();
        $medicine = Medicine::factory()->create();

        $this->actingAs($admin)->get('/obat/delete/'.$medicine->id)->assertNotFound();
        $this->actingAs($admin)->get('/admin/obat/'.$medicine->id)->assertStatus(405);

        $this->assertDatabaseHas('medicines', ['id' => $medicine->id]);
    }

    public function test_legacy_obat_url_redirects_by_role(): void
    {
        $this->get('/obat')->assertRedirect(route('catalog.index'));

        $this->actingAs(User::factory()->admin()->create())
            ->get('/obat')
            ->assertRedirect(route('admin.medicines.index'));
    }

    public function test_admin_dashboard_shows_real_counts(): void
    {
        $admin = User::factory()->admin()->create();
        Medicine::factory()->count(2)->create();
        Medicine::factory()->expired()->create();

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk();
        $this->assertSame(3, $response->viewData('totalMedicines'));
        $this->assertSame(2, $response->viewData('activeMedicines'));
        $this->assertSame(1, $response->viewData('expiredMedicines'));
    }
}
