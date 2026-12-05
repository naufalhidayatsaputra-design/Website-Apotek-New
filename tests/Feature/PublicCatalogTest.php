<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_is_public_even_without_products(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Katalog belum memiliki produk.');
    }

    public function test_catalog_and_detail_are_accessible_without_login(): void
    {
        $medicine = Medicine::factory()->create(['name' => 'Produk Uji A', 'price' => 12500]);

        $this->get('/produk')->assertOk()->assertSee('Produk Uji A')->assertSee('Rp 12.500');
        $this->get('/produk/'.$medicine->id)->assertOk()->assertSee('Produk Uji A');
    }

    public function test_expired_products_are_hidden_from_public_pages(): void
    {
        $expired = Medicine::factory()->expired()->create(['name' => 'Produk Kedaluwarsa']);
        Medicine::factory()->create(['name' => 'Produk Aktif']);

        $this->get('/produk')->assertOk()->assertSee('Produk Aktif')->assertDontSee('Produk Kedaluwarsa');
        $this->get('/')->assertOk()->assertDontSee('Produk Kedaluwarsa');
        $this->get('/produk/'.$expired->id)->assertNotFound();
    }

    public function test_unknown_product_returns_404(): void
    {
        $this->get('/produk/999999')->assertNotFound();
        $this->get('/produk/abc')->assertNotFound();
    }

    public function test_catalog_can_be_searched_by_name(): void
    {
        Medicine::factory()->create(['name' => 'Alpha Satu']);
        Medicine::factory()->create(['name' => 'Beta Dua']);

        $this->get('/produk?q=alpha')->assertOk()->assertSee('Alpha Satu')->assertDontSee('Beta Dua');
    }

    public function test_search_treats_wildcards_as_plain_text(): void
    {
        Medicine::factory()->create(['name' => 'Alpha Satu']);

        $this->get('/produk?q=%25')->assertOk()->assertDontSee('Alpha Satu');
    }

    public function test_catalog_can_be_filtered_by_category(): void
    {
        $a = Category::factory()->create();
        $b = Category::factory()->create();
        Medicine::factory()->create(['name' => 'Di Kategori A', 'category_id' => $a->id]);
        Medicine::factory()->create(['name' => 'Di Kategori B', 'category_id' => $b->id]);

        $this->get('/produk?kategori='.$a->id)
            ->assertOk()
            ->assertSee('Di Kategori A')
            ->assertDontSee('Di Kategori B');
    }

    public function test_catalog_can_be_sorted_by_price(): void
    {
        Medicine::factory()->create(['name' => 'Murah', 'price' => 1000]);
        Medicine::factory()->create(['name' => 'Mahal', 'price' => 90000]);

        $this->get('/produk?urut=harga_tertinggi')->assertOk()->assertSeeInOrder(['Mahal', 'Murah']);
        $this->get('/produk?urut=harga_terendah')->assertOk()->assertSeeInOrder(['Murah', 'Mahal']);
    }

    public function test_catalog_is_paginated(): void
    {
        Medicine::factory()->count(13)->create();

        $this->get('/produk')->assertOk()->assertSee('dari 13 produk');
        $this->get('/produk?page=2')->assertOk()->assertSee('13–13');
    }

    public function test_catalog_shows_empty_state_when_nothing_matches(): void
    {
        Medicine::factory()->create(['name' => 'Alpha Satu']);

        $this->get('/produk?q=tidakada')->assertOk()->assertSee('Tidak ada produk yang cocok');
    }

    public function test_product_without_image_shows_placeholder_text(): void
    {
        $medicine = Medicine::factory()->create(['medicine_image' => null]);

        $this->get('/produk/'.$medicine->id)->assertOk()->assertSee('Gambar belum tersedia');
    }

    public function test_legacy_image_filename_resolves_to_public_gambars_folder(): void
    {
        $medicine = Medicine::factory()->create(['medicine_image' => 'images.jpeg']);

        $this->assertSame(asset('gambars/images.jpeg'), $medicine->image_url);
    }

    public function test_legacy_urls_redirect(): void
    {
        $medicine = Medicine::factory()->create();

        $this->get('/obat/'.$medicine->id)->assertRedirect(route('catalog.show', $medicine));
        $this->get('/about')->assertRedirect('/tentang');
        $this->get('/tentang')->assertOk();
    }

    public function test_page_does_not_contain_fake_shopping_or_rating_features(): void
    {
        $medicine = Medicine::factory()->create();

        $this->get('/produk/'.$medicine->id)
            ->assertOk()
            ->assertDontSee('Add to cart')
            ->assertDontSee('reviews')
            ->assertDontSee('Lorem ipsum');
    }
}
