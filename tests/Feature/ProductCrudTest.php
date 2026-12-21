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

    public function test_authenticated_user_can_view_search_and_filter_products(): void
    {
        $user = User::factory()->create();
        Product::create([
            'nama' => 'Jaket Parka Olive',
            'kategori' => 'Outerwear',
            'harga' => 649000,
            'stok' => 12,
            'deskripsi' => 'Anti angin',
            'foto' => 'noimage.svg',
        ]);
        Product::create([
            'nama' => 'Dompet Kartu Kulit',
            'kategori' => 'Aksesori',
            'harga' => 219000,
            'stok' => 20,
            'deskripsi' => 'Kulit nabati',
            'foto' => 'noimage.svg',
        ]);

        $this->actingAs($user)
            ->get('/products?q=Parka&kategori=Outerwear')
            ->assertOk()
            ->assertSee('Jaket Parka Olive')
            ->assertDontSee('Dompet Kartu Kulit');
    }

    public function test_user_can_create_update_and_delete_product_with_image_and_rupiah_mask(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        // Create with formatted Rupiah price & uploaded image (fake file without requiring GD)
        $file1 = UploadedFile::fake()->create('parka.jpg', 120, 'image/jpeg');
        $response = $this->actingAs($user)->post('/products', [
            'nama' => 'Tas Selempang Harian',
            'kategori' => 'Tas & Carry',
            'harga' => '389.000',
            'stok' => 15,
            'deskripsi' => 'Nilon ringan tahan air.',
            'foto' => $file1,
        ]);

        $response->assertRedirect('/products');
        $product = Product::firstOrFail();
        $this->assertSame(389000, $product->harga);
        $this->assertSame(15, $product->stok);
        Storage::disk('public')->assertExists($product->foto);
        $oldFoto = $product->foto;

        // Update with new masked price & replacement image
        $file2 = UploadedFile::fake()->create('parka-v2.png', 150, 'image/png');
        $this->actingAs($user)->put("/products/{$product->id}", [
            'nama' => 'Tas Selempang Harian V2',
            'kategori' => 'Tas & Carry',
            'harga' => '425.000',
            'stok' => 8,
            'deskripsi' => 'Versi terbaru.',
            'foto' => $file2,
        ])->assertRedirect('/products');

        $product->refresh();
        $this->assertSame('Tas Selempang Harian V2', $product->nama);
        $this->assertSame(425000, $product->harga);
        Storage::disk('public')->assertMissing($oldFoto);
        Storage::disk('public')->assertExists($product->foto);
        $newFoto = $product->foto;

        // Delete product and confirm storage file cleanup
        $this->actingAs($user)->delete("/products/{$product->id}")
            ->assertRedirect('/products');

        $this->assertDatabaseCount('products', 0);
        Storage::disk('public')->assertMissing($newFoto);
    }
}
