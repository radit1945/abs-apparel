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
        $this->get('/admin/orders/1/edit')->assertRedirect('/admin/login');
        $this->put('/admin/orders/1', [])->assertRedirect('/admin/login');
        $this->post('/admin/products', [])->assertRedirect('/admin/login');
        $this->get('/admin/products/1/edit')->assertRedirect('/admin/login');
        $this->put('/admin/products/1', [])->assertRedirect('/admin/login');
        $this->patch('/admin/orders/1/status', ['status' => Order::STATUS_COMPLETED])->assertRedirect('/admin/login');
        $this->delete('/admin/orders/1')->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@absapparel.com',
            'password' => 'asepai123',
        ]);

        $this->post('/admin/login', [
            'email' => 'admin@absapparel.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/admin/login', [
            'email' => '  Admin@absapparel.com  ',
            'password' => 'asepai123',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
        $this->get('/admin')
            ->assertOk()
            ->assertSee('logo-abs.png')
            ->assertSee('Banner Aktif');

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();

        $this->get('/admin/login')->assertOk()->assertSee('logo-abs.png');
    }

    public function test_store_and_edit_order_persists_all_fields_and_validates(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post('/admin/orders', [
                'order_number' => ' 001/ABS/2026 ',
                'customer_name' => 'Tim Futsal Garuda',
                'customer_phone' => '0812-3456-7890',
                'status' => Order::STATUS_PROCESSING,
                'production_step' => '3. Sublim Printing',
            ])
            ->assertRedirect('/admin/tambah')
            ->assertSessionHas('success');

        $order = Order::where('order_number', '001/ABS/2026')->first();
        $this->assertNotNull($order);
        $this->assertSame(Order::STATUS_PROCESSING, $order->status);
        $this->assertSame('3. Sublim Printing', $order->production_step);
        $this->assertSame('https://wa.me/6281234567890', $order->whatsappUrl());

        // Edit order (keeping same order_number should pass unique ignore rule)
        $this->actingAs($admin)
            ->get("/admin/orders/{$order->id}/edit")
            ->assertOk()
            ->assertSee('001/ABS/2026');

        $this->actingAs($admin)
            ->put("/admin/orders/{$order->id}", [
                'order_number' => '001/ABS/2026',
                'customer_name' => 'Tim Futsal Garuda Updated',
                'customer_phone' => '081299998888',
                'total_price' => 1620000,
                'status' => Order::STATUS_PROCESSING,
                'production_step' => '5. Quality Control',
            ])
            ->assertRedirect('/admin')
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame('Tim Futsal Garuda Updated', $order->customer_name);
        $this->assertSame(1620000, (int) $order->total_price);
        $this->assertSame('5. Quality Control', $order->production_step);

        // Duplikat order_number harus ditolak
        $this->actingAs($admin)
            ->post('/admin/orders', [
                'order_number' => '001/ABS/2026',
                'customer_name' => 'Tim Lain',
                'status' => Order::STATUS_WAITING_DP,
                'production_step' => Order::firstStepKey(),
            ])
            ->assertSessionHasErrors('order_number');
    }

    public function test_admin_can_create_and_edit_product_with_category_material_and_description(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post('/admin/products', [
                'product_name' => 'Jersey Setelan Embos Pro',
                'category' => 'Setelan Embos Premium',
                'material' => 'Drifit Embos Jacquard 3D',
                'description' => 'Setelan baju dan celana motif embos 3D timbul.',
                'base_price' => 175000,
            ])
            ->assertRedirect('/admin')
            ->assertSessionHas('success');

        $product = Product::where('product_name', 'Jersey Setelan Embos Pro')->first();
        $this->assertNotNull($product);
        $this->assertSame('Setelan Embos Premium', $product->category);
        $this->assertSame('Drifit Embos Jacquard 3D', $product->material);

        $this->actingAs($admin)
            ->get("/admin/products/{$product->id}/edit")
            ->assertOk()
            ->assertSee('Jersey Setelan Embos Pro');

        $this->actingAs($admin)
            ->put("/admin/products/{$product->id}", [
                'product_name' => 'Jersey Setelan Embos V2',
                'category' => 'Setelan Embos Premium',
                'material' => 'Drifit Embos Premium',
                'description' => 'Edisi terbaru dengan jahitan rantai presisi.',
                'base_price' => 180000,
            ])
            ->assertRedirect('/admin')
            ->assertSessionHas('success');

        $product->refresh();
        $this->assertSame('Jersey Setelan Embos V2', $product->product_name);
        $this->assertSame(180000, (int) $product->base_price);
        $this->assertSame('Drifit Embos Premium', $product->material);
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

        $this->actingAs($admin)
            ->patch("/admin/orders/{$order->id}/status", [
                'status' => 'Invalid',
            ])
            ->assertSessionHasErrors('status');

        $this->actingAs($admin)
            ->patch("/admin/orders/{$order->id}/status", [
                'production_step' => '4. Cutting & Sewing',
            ])
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame(Order::STATUS_PROCESSING, $order->status);
        $this->assertSame('4. Cutting & Sewing', $order->production_step);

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

        $this->post('/cek-pesanan', ['order_number' => '  055/ABS/2026  '])
            ->assertRedirect(route('tracking', ['resi' => '055/ABS/2026']));

        $this->get(route('tracking', ['resi' => '055/ABS/2026']))
            ->assertOk()
            ->assertSee('055/ABS/2026')
            ->assertSee('Budi Santoso')
            ->assertSee('4. Cutting &amp; Sewing', false)
            ->assertSee('Step 4/7');

        $this->get(route('tracking', ['resi' => 'TIDAK-ADA']))
            ->assertOk()
            ->assertSee('tidak ditemukan');
    }

    public function test_homepage_renders_editorial_sections_kids_size_faq_and_direct_maps(): void
    {
        Product::create([
            'product_name' => 'Jersey "Pro" <Series>',
            'category' => 'Setelan Embos Premium',
            'material' => 'Drifit Embos Jacquard 3D',
            'description' => 'Bahan embos premium untuk tim.',
            'base_price' => 175000,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertDontSee('cdn.tailwindcss.com')
            ->assertDontSee('l.instagram.com')
            ->assertSee('https://maps.app.goo.gl/iNtNxGLKTgUUwARQ9')
            ->assertSee('Custom Sportswear Manufacturer')
            ->assertSee('Setelan Embos Premium')
            ->assertSee('Anak (XS–XL)')
            ->assertSee('Design Validation')
            ->assertSee('Payment Confirmed')
            ->assertSee('Sublim Printing')
            ->assertSee('Cutting &amp; Sewing', false)
            ->assertSee('Quality Control')
            ->assertSee('Packing')
            ->assertSee('Ready to Ship')
            ->assertSee('FAQ')
            ->assertSee('Order via WhatsApp')
            ->assertSee('jerseyBlueprintSvg')
            ->assertSee('@abs.apparels')
            ->assertSee('@radtyds');

        $this->get('/cek-pesanan')->assertOk()->assertDontSee('cdn.tailwindcss.com')->assertSee('Kembali ke Beranda');
        $this->get('/admin/login')->assertOk()->assertDontSee('cdn.tailwindcss.com');
    }
}
