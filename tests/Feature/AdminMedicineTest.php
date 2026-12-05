<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminMedicineTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->admin = User::factory()->admin()->create();
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Obat Uji',
            'category_id' => Category::factory()->create()->id,
            'price' => 15000,
            'description' => 'Deskripsi uji.',
            'expired' => now()->addYear()->format('Y-m-d'),
        ], $overrides);
    }

    public function test_admin_can_create_medicine_with_image(): void
    {
        $payload = $this->validPayload(['image' => UploadedFile::fake()->image('foto.jpg')]);

        $this->actingAs($this->admin)
            ->post('/admin/obat', $payload)
            ->assertRedirect(route('admin.medicines.index'))
            ->assertSessionHas('sukses');

        $medicine = Medicine::firstOrFail();
        $this->assertSame('Obat Uji', $medicine->name);
        $this->assertSame($payload['category_id'], $medicine->category_id);
        $this->assertStringStartsWith('medicines/', $medicine->medicine_image);
        $this->assertNotSame('foto.jpg', basename($medicine->medicine_image));
        Storage::disk('public')->assertExists($medicine->medicine_image);
    }

    public function test_admin_can_create_medicine_without_image(): void
    {
        $this->actingAs($this->admin)->post('/admin/obat', $this->validPayload())->assertRedirect();

        $this->assertNull(Medicine::firstOrFail()->medicine_image);
    }

    public function test_create_is_rejected_for_invalid_data(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/obat', [
                'name' => '',
                'category_id' => 9999,
                'price' => '-5',
                'description' => '',
                'expired' => 'bukan-tanggal',
            ])
            ->assertSessionHasErrors(['name', 'category_id', 'price', 'description', 'expired']);

        $this->assertDatabaseCount('medicines', 0);
    }

    public function test_price_must_be_a_whole_number(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/obat', $this->validPayload(['price' => 'abc']))
            ->assertSessionHasErrors('price');

        $this->actingAs($this->admin)
            ->post('/admin/obat', $this->validPayload(['price' => '12.5']))
            ->assertSessionHasErrors('price');
    }

    public function test_new_medicine_cannot_already_be_expired(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/obat', $this->validPayload(['expired' => now()->subDay()->format('Y-m-d')]))
            ->assertSessionHasErrors('expired');
    }

    public function test_non_image_upload_is_rejected(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/obat', $this->validPayload([
                'image' => UploadedFile::fake()->create('shell.php', 10, 'application/x-php'),
            ]))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('medicines', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_svg_and_oversized_images_are_rejected(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/obat', $this->validPayload([
                'image' => UploadedFile::fake()->create('x.svg', 5, 'image/svg+xml'),
            ]))
            ->assertSessionHasErrors('image');

        $this->actingAs($this->admin)
            ->post('/admin/obat', $this->validPayload([
                'image' => UploadedFile::fake()->image('besar.jpg')->size(4096),
            ]))
            ->assertSessionHasErrors('image');
    }

    public function test_update_keeps_existing_image_when_no_new_file_is_uploaded(): void
    {
        Storage::disk('public')->put('medicines/lama.jpg', 'x');
        $medicine = Medicine::factory()->create(['medicine_image' => 'medicines/lama.jpg']);

        $this->actingAs($this->admin)
            ->put('/admin/obat/'.$medicine->id, $this->validPayload(['name' => 'Nama Baru', 'category_id' => $medicine->category_id]))
            ->assertRedirect(route('admin.medicines.index'));

        $medicine->refresh();
        $this->assertSame('Nama Baru', $medicine->name);
        $this->assertSame('medicines/lama.jpg', $medicine->medicine_image);
        Storage::disk('public')->assertExists('medicines/lama.jpg');
    }

    public function test_update_replaces_managed_image_and_removes_the_old_file(): void
    {
        Storage::disk('public')->put('medicines/lama.jpg', 'x');
        $medicine = Medicine::factory()->create(['medicine_image' => 'medicines/lama.jpg']);

        $this->actingAs($this->admin)
            ->put('/admin/obat/'.$medicine->id, $this->validPayload([
                'category_id' => $medicine->category_id,
                'image' => UploadedFile::fake()->image('baru.png'),
            ]))
            ->assertRedirect();

        $medicine->refresh();
        $this->assertNotSame('medicines/lama.jpg', $medicine->medicine_image);
        Storage::disk('public')->assertExists($medicine->medicine_image);
        Storage::disk('public')->assertMissing('medicines/lama.jpg');
    }

    public function test_editing_an_already_expired_medicine_is_allowed(): void
    {
        $medicine = Medicine::factory()->expired()->create();

        $this->actingAs($this->admin)
            ->put('/admin/obat/'.$medicine->id, $this->validPayload([
                'name' => 'Diubah',
                'category_id' => $medicine->category_id,
                'expired' => $medicine->expired->format('Y-m-d'),
            ]))
            ->assertSessionHasNoErrors();

        $this->assertSame('Diubah', $medicine->fresh()->name);
    }

    public function test_updating_unknown_medicine_returns_404(): void
    {
        $this->actingAs($this->admin)->put('/admin/obat/99999', $this->validPayload())->assertNotFound();
        $this->actingAs($this->admin)->delete('/admin/obat/99999')->assertNotFound();
    }

    public function test_delete_removes_record_and_managed_image(): void
    {
        Storage::disk('public')->put('medicines/hapus.jpg', 'x');
        $medicine = Medicine::factory()->create(['medicine_image' => 'medicines/hapus.jpg']);

        $this->actingAs($this->admin)
            ->delete('/admin/obat/'.$medicine->id)
            ->assertRedirect(route('admin.medicines.index'));

        $this->assertDatabaseMissing('medicines', ['id' => $medicine->id]);
        Storage::disk('public')->assertMissing('medicines/hapus.jpg');
    }

    public function test_delete_never_touches_legacy_files_in_public_gambars(): void
    {
        $medicine = Medicine::factory()->create(['medicine_image' => 'images.jpeg']);

        $this->assertFalse($medicine->hasManagedImage());

        $this->actingAs($this->admin)->delete('/admin/obat/'.$medicine->id)->assertRedirect();

        $this->assertDatabaseMissing('medicines', ['id' => $medicine->id]);
    }

    public function test_admin_list_supports_search_filter_and_pagination(): void
    {
        $other = Category::factory()->create();
        Medicine::factory()->create(['name' => 'Cari Saya']);
        Medicine::factory()->create(['name' => 'Lainnya', 'category_id' => $other->id]);
        Medicine::factory()->expired()->create(['name' => 'Sudah Lewat']);

        $this->actingAs($this->admin)->get('/admin/obat?q=cari')->assertSee('Cari Saya')->assertDontSee('Lainnya');
        $this->actingAs($this->admin)->get('/admin/obat?kategori='.$other->id)->assertSee('Lainnya')->assertDontSee('Cari Saya');
        $this->actingAs($this->admin)->get('/admin/obat?status=kedaluwarsa')->assertSee('Sudah Lewat')->assertDontSee('Cari Saya');

        Medicine::factory()->count(16)->create();
        $this->actingAs($this->admin)->get('/admin/obat?page=2')->assertOk();
    }

    public function test_admin_list_still_shows_expired_items_with_label(): void
    {
        Medicine::factory()->expired()->create(['name' => 'Sudah Lewat']);

        $this->actingAs($this->admin)->get('/admin/obat')->assertSee('Sudah Lewat')->assertSee('Kedaluwarsa');
    }
}
