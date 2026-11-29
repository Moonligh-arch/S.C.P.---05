<?php

namespace Tests\Feature;

use App\Enums\KategoriProduk;
use App\Models\Merek;
use App\Models\Order;
use App\Models\Produk;
use App\Models\StockTransaction;
use App\Models\User;
use App\Models\VarianProduk;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TransaksiFlowTest extends TestCase
{
    use RefreshDatabase;

    private function buatProdukDanVarian(int $stok = 10): VarianProduk
    {
        $merek = Merek::create(['nama' => 'Samsung']);
        $produk = Produk::create([
            'merek_id' => $merek->id,
            'nama' => 'Galaxy S24',
            'kategori' => KategoriProduk::Flagship,
            'deskripsi' => 'Flagship smartphone',
        ]);

        return VarianProduk::create([
            'produk_id' => $produk->id,
            'ram' => '8GB',
            'penyimpanan' => '256GB',
            'warna' => 'Hitam',
            'harga' => 12000000,
            'stok' => $stok,
        ]);
    }

    private function buatPembeli(bool $alamatLengkap = true): User
    {
        return User::create([
            'name' => 'Budi Pembeli',
            'email' => 'budi' . uniqid() . '@example.com',
            'password' => 'password',
            'role' => User::ROLE_PEMBELI,
            'telepon' => '08123456789',
            'alamat_pengiriman' => $alamatLengkap ? 'Jl. Merdeka No. 1' : null,
            'kota' => $alamatLengkap ? 'Jember' : null,
            'provinsi' => $alamatLengkap ? 'Jawa Timur' : null,
            'kode_pos' => $alamatLengkap ? '68121' : null,
        ]);
    }

    public function test_admin_seeder_dan_proteksi_role_admin(): void
    {
        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'admin@scp05.com')->first();
        $this->assertNotNull($admin);
        $this->assertEquals(User::ROLE_ADMIN, $admin->role);

        $pembeli = $this->buatPembeli();
        $this->actingAs($pembeli)->get('/admin/orders')->assertStatus(403);
        $this->actingAs($admin)->get('/admin/orders')->assertStatus(200);
    }

    public function test_alur_transaksi_lengkap_sampai_ulasan(): void
    {
        Storage::fake('public');

        $this->seed(AdminSeeder::class);
        $admin = User::where('email', 'admin@scp05.com')->first();
        $pembeli = $this->buatPembeli(true);
        $varian = $this->buatProdukDanVarian(5);

        // 1. Checkout page
        $this->actingAs($pembeli)
            ->get(route('checkout.create', ['product_variant_id' => $varian->id, 'quantity' => 2]))
            ->assertStatus(200)
            ->assertSee('Galaxy S24')
            ->assertSee('Buat Pesanan');

        // 2. Store order
        $response = $this->actingAs($pembeli)->post(route('checkout.store'), [
            'product_variant_id' => $varian->id,
            'quantity' => 2,
            'payment_method' => 'Bank BRI',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('transaksi.show', $order));
        $this->assertEquals(Order::STATUS_PENDING, $order->status);
        $this->assertEquals(24000000, (int) $order->total_amount);
        $this->assertEquals(3, $varian->fresh()->stok);
        $this->assertDatabaseHas('stock_transactions', [
            'varian_produk_id' => $varian->id,
            'order_id' => $order->id,
            'type' => StockTransaction::TYPE_OUT,
            'quantity' => 2,
        ]);

        // 3. Upload bukti bayar
        $this->actingAs($pembeli)->post(route('transaksi.bayar', $order), [
            'proof_image' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect(route('transaksi.show', $order));

        $this->assertEquals(Order::STATUS_WAITING_VERIFICATION, $order->fresh()->status);

        // 4. Admin reject -> back to pending, then upload again, then verify -> paid
        $this->actingAs($admin)->post(route('admin.orders.reject', $order));
        $this->assertEquals(Order::STATUS_PENDING, $order->fresh()->status);

        $this->actingAs($pembeli)->post(route('transaksi.bayar', $order), [
            'proof_image' => UploadedFile::fake()->image('bukti2.png'),
        ]);
        $this->assertEquals(Order::STATUS_WAITING_VERIFICATION, $order->fresh()->status);

        $this->actingAs($admin)->post(route('admin.orders.verify', $order));
        $this->assertEquals(Order::STATUS_PAID, $order->fresh()->status);

        // 5. Admin ship
        $this->actingAs($admin)->post(route('admin.orders.ship', $order), [
            'courier' => 'JNE',
            'tracking_number' => 'JNE123456789',
        ]);
        $this->assertEquals(Order::STATUS_SHIPPED, $order->fresh()->status);
        $this->assertEquals('JNE123456789', $order->fresh()->shipment->tracking_number);

        // 6. Buyer confirm received
        $this->actingAs($pembeli)->post(route('transaksi.terima', $order));
        $this->assertEquals(Order::STATUS_COMPLETED, $order->fresh()->status);
        $this->assertNotNull($order->fresh()->shipment->delivered_at);

        // 7. Buyer submit rating
        $this->actingAs($pembeli)->post(route('transaksi.ulasan', $order), [
            'produk_id' => $varian->produk_id,
            'rating' => 5,
            'komentar' => 'Barang mantap dan original!',
        ]);
        $this->assertDatabaseHas('ulasan', [
            'produk_id' => $varian->produk_id,
            'user_id' => $pembeli->id,
            'rating' => 5,
        ]);
    }

    public function test_auto_cancel_setelah_24_jam_mengembalikan_stok(): void
    {
        $pembeli = $this->buatPembeli(true);
        $varian = $this->buatProdukDanVarian(10);

        $this->actingAs($pembeli)->post(route('checkout.store'), [
            'product_variant_id' => $varian->id,
            'quantity' => 3,
            'payment_method' => 'Bank Jago',
        ]);

        $order = Order::first();
        $this->assertEquals(7, $varian->fresh()->stok);

        // Simulasikan sudah lewat 24 jam
        Order::where('id', $order->id)->update([
            'created_at' => now()->subHours(25),
        ]);

        $this->actingAs($pembeli)->get(route('transaksi.show', $order))->assertStatus(200);

        $this->assertEquals(Order::STATUS_CANCELLED, $order->fresh()->status);
        $this->assertEquals(10, $varian->fresh()->stok);
        $this->assertDatabaseHas('stock_transactions', [
            'varian_produk_id' => $varian->id,
            'order_id' => $order->id,
            'type' => StockTransaction::TYPE_IN,
            'quantity' => 3,
        ]);
    }
}
