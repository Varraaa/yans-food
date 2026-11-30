<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MobileApiIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected User $cashier;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cashier = User::factory()->create([
            'name' => 'Kasir Utama',
            'email' => 'kasir@yansfood.id',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $category = ProductCategory::create([
            'name' => 'Kudapan',
            'slug' => 'kudapan',
        ]);

        $this->product = Product::create([
            'category_id' => $category->id,
            'name' => 'Dimsum Ayam',
            'price' => 17000,
            'stock' => 50,
            'unit' => 'porsi',
            'status' => 'available',
        ]);
    }

    public function test_mobile_login_returns_sanctum_token(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'kasir@yansfood.id',
            'password' => 'password123',
            'device_name' => 'Android Phone',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'token',
                'token_type',
                'user' => ['id', 'name', 'email', 'role'],
            ]);

        $this->assertTrue($response['success']);
    }

    public function test_mobile_dashboard_returns_realtime_kpis(): void
    {
        $token = $this->cashier->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/dashboard');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'kpis' => [
                    'today_income',
                    'today_transactions_count',
                    'today_expense',
                    'net_profit',
                ],
                'recent_transactions',
            ]);
    }

    public function test_mobile_pos_can_create_transaction_and_sync_kpis(): void
    {
        $token = $this->cashier->createToken('test')->plainTextToken;

        // Buat transaksi POS dari mobile
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/transactions', [
                'items' => [
                    [
                        'product_id' => $this->product->id,
                        'quantity' => 2,
                    ],
                ],
                'payment_method' => 'CASH',
                'amount_paid' => 50000,
                'discount' => 0,
                'customer_name' => 'Budi Santoso',
            ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
            ]);

        // Verifikasi transaksi tersimpan di database
        $this->assertDatabaseHas('transactions', [
            'customer_name' => 'Budi Santoso',
            'total' => 34000, // 2 x 17000
            'status' => 'completed',
        ]);

        // Verifikasi stok berkurang
        $this->product->refresh();
        $this->assertEquals(48, $this->product->stock);

        // Verifikasi endpoint today mengembalikan 1 transaksi
        $todayResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/transactions/today');

        $todayResponse->assertStatus(200);
        $this->assertEquals(1, $todayResponse['count']);
        $this->assertEquals(34000, $todayResponse['total_income']);

        // Verifikasi real-time sync endpoint
        $syncResponse = $this->getJson('/api/realtime/sync?last_transaction_id=0');
        $syncResponse->assertStatus(200);
        $this->assertTrue($syncResponse['has_updates']);
        $this->assertEquals(1, $syncResponse['kpis']['today_transactions_count']);
    }

    public function test_product_catalog_returns_available_products(): void
    {
        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'categories',
                'products',
            ]);

        $this->assertCount(1, $response['products']);
        $this->assertEquals('Dimsum Ayam', $response['products'][0]['name']);
    }
}
