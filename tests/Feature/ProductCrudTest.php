<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_products(): void
    {
        $this->get('/products')->assertRedirect('/login');
    }

    public function test_login_page_renders_horology_brand_and_carousel(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Selamat datang')
            ->assertSee('kembali!')
            ->assertSee('Isi Akun Demo')
            ->assertDontSee('HOROLOGY STUDIO')
            ->assertSee('role="tab"', false)
            ->assertSee('watch-obsidian-shinobi.jpg')
            ->assertSee('watch-kuromi-charm.jpg')
            ->assertSee('watch-crimson-crow.jpg')
            ->assertSee('watch-emerald-wave.jpg')
            ->assertSee('watch-indigo-mecha.jpg');
    }

    public function test_authenticated_user_can_view_search_and_filter_products(): void
    {
        $user = User::factory()->create();
        Product::create([
            'nama' => 'KaryaLoka Karasu Crimson — 40mm',
            'kategori' => 'Limited Collab',
            'harga' => 4850000,
            'stok' => 12,
            'deskripsi' => 'Seiko NH35 otomatis',
            'foto' => 'noimage.svg',
        ]);
        Product::create([
            'nama' => 'KaryaLoka Ryujin Jade — Dress',
            'kategori' => 'Dress Watch',
            'harga' => 2450000,
            'stok' => 20,
            'deskripsi' => 'Kaca safir tipis',
            'foto' => 'noimage.svg',
        ]);

        $this->actingAs($user)
            ->get('/products?q=Karasu&kategori=Limited+Collab')
            ->assertOk()
            ->assertSee('KaryaLoka Karasu Crimson — 40mm')
            ->assertDontSee('KaryaLoka Ryujin Jade — Dress');
    }

    public function test_user_can_create_update_and_delete_product_with_image_and_rupiah_mask(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        // Create with formatted Rupiah price & uploaded image (fake file without requiring GD)
        $file1 = UploadedFile::fake()->create('mecha-watch.jpg', 120, 'image/jpeg');
        $response = $this->actingAs($user)->post('/products', [
            'nama' => 'KaryaLoka Aegis Mecha Chrono',
            'kategori' => 'Chronograph',
            'harga' => '6.890.000',
            'stok' => 15,
            'deskripsi' => 'Baja 316L dan kaca safir.',
            'foto' => $file1,
        ]);

        $response->assertRedirect('/products');
        $product = Product::firstOrFail();
        $this->assertSame(6890000, $product->harga);
        $this->assertSame(15, $product->stok);
        Storage::disk('public')->assertExists($product->foto);
        $oldFoto = $product->foto;

        // Update with new masked price & replacement image
        $file2 = UploadedFile::fake()->create('mecha-watch-v2.png', 150, 'image/png');
        $this->actingAs($user)->put("/products/{$product->id}", [
            'nama' => 'KaryaLoka Aegis Mecha Chrono V2',
            'kategori' => 'Chronograph',
            'harga' => '7.150.000',
            'stok' => 8,
            'deskripsi' => 'Edisi pembaruan.',
            'foto' => $file2,
        ])->assertRedirect('/products');

        $product->refresh();
        $this->assertSame('KaryaLoka Aegis Mecha Chrono V2', $product->nama);
        $this->assertSame(7150000, $product->harga);
        Storage::disk('public')->assertMissing($oldFoto);
        Storage::disk('public')->assertExists($product->foto);
        $newFoto = $product->foto;

        // Delete product and confirm storage file cleanup
        $this->actingAs($user)->delete("/products/{$product->id}")
            ->assertRedirect('/products');

        $this->assertDatabaseCount('products', 0);
        Storage::disk('public')->assertMissing($newFoto);
    }

    public function test_dashboard_renders_operational_banners_and_low_stock_metrics(): void
    {
        $user = User::factory()->create();
        Product::create([
            'nama' => 'KaryaLoka × Karasu Crimson Edition — 40mm',
            'kategori' => 'Limited Collab',
            'harga' => 4850000,
            'stok' => 4,
            'deskripsi' => 'Seiko NH35 edisi 500 pcs.',
            'foto' => 'watch-crimson-crow.jpg',
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Ringkasan Dasbor KaryaLoka')
            ->assertSee('Perhatian Restock:')
            ->assertSee('Katalog Operasional Aktif')
            ->assertSee('KaryaLoka × Karasu Crimson Edition — 40mm');
    }

    public function test_deleting_product_with_protected_seed_jpg_does_not_delete_seed_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('watch-crimson-crow.jpg', 'fake-image-content');
        Storage::disk('public')->put('watch-kuromi-charm.jpg', 'fake-kuromi-content');

        $user = User::factory()->create();
        $product = Product::create([
            'nama' => 'Seeded Crimson Watch',
            'kategori' => 'Limited Collab',
            'harga' => 4850000,
            'stok' => 10,
            'deskripsi' => 'Protected seed image test.',
            'foto' => 'watch-crimson-crow.jpg',
        ]);
        $kuromi = Product::create([
            'nama' => 'Seeded Kuromi Watch',
            'kategori' => 'Limited Collab',
            'harga' => 3290000,
            'stok' => 7,
            'deskripsi' => 'Protected Kuromi seed image test.',
            'foto' => 'watch-kuromi-charm.jpg',
        ]);

        $this->actingAs($user)
            ->delete("/products/{$product->id}")
            ->assertRedirect('/products');

        $this->actingAs($user)
            ->delete("/products/{$kuromi->id}")
            ->assertRedirect('/products');

        $this->assertDatabaseCount('products', 0);
        Storage::disk('public')->assertExists('watch-crimson-crow.jpg');
        Storage::disk('public')->assertExists('watch-kuromi-charm.jpg');
    }

    public function test_low_stock_filter_is_preserved_in_search_form_and_filters_accurately(): void
    {
        $user = User::factory()->create();
        Product::create([
            'nama' => 'Diver Stok Rendah',
            'kategori' => 'Diver',
            'harga' => 5490000,
            'stok' => 3,
            'deskripsi' => 'Menipis',
            'foto' => 'watch-emerald-wave.jpg',
        ]);
        Product::create([
            'nama' => 'Diver Stok Aman',
            'kategori' => 'Diver',
            'harga' => 5490000,
            'stok' => 25,
            'deskripsi' => 'Aman',
            'foto' => 'watch-emerald-wave.jpg',
        ]);

        $this->actingAs($user)
            ->get('/products?stok=menipis&q=Diver')
            ->assertOk()
            ->assertSee('Diver Stok Rendah')
            ->assertDontSee('Diver Stok Aman')
            ->assertSee('<input type="hidden" name="stok" value="menipis">', false);
    }

    public function test_products_index_renders_kpi_cards_pill_cta_and_table_actions(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'nama' => 'KaryaLoka × Kurama Ninja Fox Nine-Tails — Automatic',
            'kategori' => 'Automatic',
            'harga' => 4250000,
            'stok' => 14,
            'deskripsi' => 'Dial oranye-hitam aksen cakra emas.',
            'foto' => 'watch-ninja-fox.jpg',
        ]);

        $this->actingAs($user)
            ->get('/products')
            ->assertOk()
            ->assertSee('Total Koleksi')
            ->assertSee('Total Unit Stok')
            ->assertSee('Nilai Katalog')
            ->assertSee('shadow-[2px_2px_0_#142023]', false)
            ->assertSee('Detail')
            ->assertSee('Edit')
            ->assertSee('Hapus')
            ->assertSee($product->nama);

        $this->actingAs($user)
            ->get('/products/create')
            ->assertOk()
            ->assertSee('Tambah Edisi Baru');

        $this->actingAs($user)
            ->get("/products/{$product->id}/edit")
            ->assertOk()
            ->assertSee('Edit Produk')
            ->assertSee($product->nama);
    }

    public function test_deleting_product_with_new_anime_seed_jpgs_preserves_seed_files(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('watch-ninja-fox.jpg', 'fake-fox');
        Storage::disk('public')->put('watch-cosmic-sorcerer.jpg', 'fake-sorcerer');

        $user = User::factory()->create();
        $fox = Product::create([
            'nama' => 'Seeded Ninja Fox Watch',
            'kategori' => 'Automatic',
            'harga' => 4250000,
            'stok' => 14,
            'deskripsi' => 'Protected fox seed test.',
            'foto' => 'watch-ninja-fox.jpg',
        ]);
        $sorcerer = Product::create([
            'nama' => 'Seeded Cosmic Sorcerer Watch',
            'kategori' => 'Dress Watch',
            'harga' => 4650000,
            'stok' => 11,
            'deskripsi' => 'Protected sorcerer seed test.',
            'foto' => 'watch-cosmic-sorcerer.jpg',
        ]);

        $this->actingAs($user)->delete("/products/{$fox->id}")->assertRedirect('/products');
        $this->actingAs($user)->delete("/products/{$sorcerer->id}")->assertRedirect('/products');

        $this->assertDatabaseCount('products', 0);
        Storage::disk('public')->assertExists('watch-ninja-fox.jpg');
        Storage::disk('public')->assertExists('watch-cosmic-sorcerer.jpg');
    }
}
