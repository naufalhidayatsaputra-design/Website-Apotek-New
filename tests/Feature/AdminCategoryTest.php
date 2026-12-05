<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_a_category(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/kategori', ['name' => 'Vitamin'])->assertRedirect(route('admin.categories.index'));
        $category = Category::where('name', 'Vitamin')->firstOrFail();

        $this->actingAs($admin)->put('/admin/kategori/'.$category->id, ['name' => 'Vitamin & Suplemen'])->assertRedirect();
        $this->assertSame('Vitamin & Suplemen', $category->fresh()->name);

        $this->actingAs($admin)->delete('/admin/kategori/'.$category->id)->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_name_is_required_and_unique(): void
    {
        $admin = User::factory()->admin()->create();
        Category::factory()->create(['name' => 'Vitamin']);

        $this->actingAs($admin)->post('/admin/kategori', ['name' => ''])->assertSessionHasErrors('name');
        $this->actingAs($admin)->post('/admin/kategori', ['name' => 'Vitamin'])->assertSessionHasErrors('name');
    }

    public function test_updating_a_category_with_its_own_name_is_allowed(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Vitamin']);

        $this->actingAs($admin)
            ->put('/admin/kategori/'.$category->id, ['name' => 'Vitamin', 'description' => 'Baru'])
            ->assertSessionHasNoErrors();
    }

    public function test_category_in_use_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $medicine = Medicine::factory()->create();

        $this->actingAs($admin)
            ->delete('/admin/kategori/'.$medicine->category_id)
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('gagal');

        $this->assertDatabaseHas('categories', ['id' => $medicine->category_id]);
    }

    public function test_regular_user_cannot_manage_categories(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/admin/kategori', ['name' => 'X'])->assertForbidden();
        $this->assertDatabaseCount('categories', 0);
    }
}
