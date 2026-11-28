<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppLogicAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_routes(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/tambah')->assertRedirect('/admin/login');
        $this->post('/admin/orders', [])->assertRedirect('/admin/login');
        $this->post('/admin/products', [])->assertRedirect('/admin/login');
        $this->patch('/admin/orders/1/status', ['status' => Order::STATUS_COMPLETED])->assertRedirect('/admin/login');
        $this->delete('/admin/orders/1')->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@absapparel.com',
            'password' => 'admin12345',
        ]);

        $this->post('/admin/login', [
            'email' => 'admin@absapparel.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/admin/login', [
            'email' => 'admin@absapparel.com',
            'password' => 'admin12345',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);

        $this->get('/admin')->assertOk();

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_store_order_persists_status_and_production_step_and_validates(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post('/admin/orders', [
                'order_number' => ' 001/ABS/2026 ',
                'customer_name' => 'Tim Futsal Garuda',
                'customer_phone' => '0812-3456-7890',
                'status' => Order::STATUS_PROCESSING,
                'production_step' => '3. Print Sublimasi',
            ])
            ->assertRedirect('/admin/tambah')
            ->assertSessionHas('success');

        $order = Order::where('order_number', '001/ABS/2026')->first();
        $this->assertNotNull($order);
        $this->assertSame(Order::STATUS_PROCESSING, $order->status);
        $this->assertSame('3. Print Sublimasi', $order->production_step);
        $this->assertSame('https://wa.me/6281234567890', $order->whatsappUrl());

        // Duplikat order_number harus ditolak
        $this->actingAs($admin)
            ->post('/admin/orders', [
                'order_number' => '001/ABS/2026',
                'customer_name' => 'Tim Lain',
                'status' => Order::STATUS_WAITING_DP,
                'production_step' => Order::firstStepKey(),
            ])
            ->assertSessionHasErrors('order_number');

        // Status / step tidak valid harus ditolak
        $this->actingAs($admin)
            ->post('/admin/orders', [
                'order_number' => '002/ABS/2026',
                'customer_name' => 'Tim B',
                'status' => 'Status Ngawur',
                'production_step' => '99. Langkah Fiktif',
            ])
            ->assertSessionHasErrors(['status', 'production_step']);
    }

    public function test_update_order_status_validates_and_syncs_status_with_step(): void
    {
        $admin = User::factory()->create();

        $order = Order::create([
            'order_number' => '010/ABS/2026',
            'customer_name' => 'FC Nusantara',
            'customer_phone' => '081312345678',
            'total_price' => 0,
            'status' => Order::STATUS_WAITING_DP,
            'production_step' => Order::firstStepKey(),
        ]);

        // Input tidak valid ditolak
        $this->actingAs($admin)
            ->patch("/admin/orders/{$order->id}/status", [
                'status' => 'Invalid',
            ])
            ->assertSessionHasErrors('status');

        // Pindah ke tahap 4 otomatis menaikkan status ke Sedang Diproses
        $this->actingAs($admin)
            ->patch("/admin/orders/{$order->id}/status", [
                'production_step' => '4. Press & Cutting Pola',
            ])
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame(Order::STATUS_PROCESSING, $order->status);
        $this->assertSame('4. Press & Cutting Pola', $order->production_step);

        // Pindah ke status Selesai otomatis menyinkronkan ke tahap 7
        $this->actingAs($admin)
            ->patch("/admin/orders/{$order->id}/status", [
                'status' => Order::STATUS_COMPLETED,
            ])
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame(Order::STATUS_COMPLETED, $order->status);
        $this->assertSame(Order::lastStepKey(), $order->production_step);
    }

    public function test_tracking_supports_get_query_and_post_prg_redirect_and_legacy_step_labels(): void
    {
        Order::create([
            'order_number' => '055/ABS/2026',
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '085211112222',
            'total_price' => 0,
            'status' => Order::STATUS_PROCESSING,
            'production_step' => '4. Press & Cutting', // format legacy di DB
        ]);

        // POST harus redirect ke GET /cek-pesanan?resi=...
        $this->post('/cek-pesanan', ['order_number' => '  055/ABS/2026  '])
            ->assertRedirect(route('tracking', ['resi' => '055/ABS/2026']));

        // GET harus merender detail pesanan dan tahap yang sinkron
        $this->get(route('tracking', ['resi' => '055/ABS/2026']))
            ->assertOk()
            ->assertSee('055/ABS/2026')
            ->assertSee('Budi Santoso')
            ->assertSee('4. Press & Cutting Pola')
            ->assertSee('Step 4/7');

        // Resi tidak ditemukan menampilkan pesan jelas tanpa error 500
        $this->get(route('tracking', ['resi' => 'TIDAK-ADA']))
            ->assertOk()
            ->assertSee('tidak ditemukan');
    }

    public function test_homepage_renders_synced_steps_and_clean_maps_link(): void
    {
        Product::create([
            'product_name' => 'Jersey "Pro" <Series>',
            'base_price' => 150000,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertDontSee('cdn.tailwindcss.com')
            ->assertSee('https://maps.app.goo.gl/iNtNxGLKTgUUwARQ9')
            ->assertDontSee('l.instagram.com')
            ->assertSee('Konfirmasi Pembayaran')
            ->assertSee('Desain &amp; Validasi Mockup', false)
            ->assertSee('Packing &amp; Siap Kirim', false);

        $this->get('/cek-pesanan')->assertOk()->assertDontSee('cdn.tailwindcss.com');
        $this->get('/admin/login')->assertOk()->assertDontSee('cdn.tailwindcss.com');
    }
}
