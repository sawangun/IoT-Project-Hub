<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class CheckoutPickupTest extends TestCase
{
    public function test_locker_preference_survives_checkout_and_a_retry_does_not_consume_stock_twice(): void
    {
        DB::unprepared('
            CREATE TABLE profiles (id TEXT PRIMARY KEY, email TEXT, role TEXT, is_verified INTEGER);
            CREATE TABLE orders (id INTEGER PRIMARY KEY, user_id TEXT, checkout_key TEXT, total INTEGER,
                payment_method TEXT, status TEXT, created_at TEXT, updated_at TEXT);
            CREATE TABLE order_items (order_id INTEGER, kit_id INTEGER, component_id INTEGER, qty INTEGER, unit_price INTEGER);
            CREATE TABLE lockers (id INTEGER PRIMARY KEY, code TEXT, status TEXT);
            CREATE TABLE components (id INTEGER PRIMARY KEY, name TEXT, stock INTEGER, price INTEGER);
        ');
        $migration = require database_path('migrations/2026_12_05_000001_add_order_pickup_details.php');
        $migration->up();
        $user = User::create(['id' => (string) Str::uuid(), 'email' => 'student@example.test', 'role' => 'mahasiswa', 'is_verified' => true]);
        DB::table('lockers')->insert(['id' => 1, 'code' => 'A-01', 'status' => 'occupied']);
        DB::table('components')->insert(['id' => 1, 'name' => 'Sensor', 'stock' => 3, 'price' => 12000]);
        $order = [
            'checkout_key' => (string) Str::uuid(), 'items' => [['type' => 'component', 'id' => 1, 'qty' => 2]],
            'payment_method' => 'cod', 'pickup_method' => 'smart_locker', 'locker_id' => 1, 'notes' => 'Sertakan kabel.',
        ];
        $this->actingAs($user)->post('/checkout', $order)->assertSessionHasErrors('locker_id');
        $this->assertDatabaseCount('orders', 0);
        DB::table('lockers')->where('id', 1)->update(['status' => 'available']);
        $this->post('/checkout', $order)->assertRedirect(route('checkout.payment', 1));
        $this->post('/checkout', $order)->assertRedirect(route('checkout.payment', 1));
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseHas('orders', ['id' => 1, 'total' => 24000]);
        $this->assertDatabaseHas('components', ['id' => 1, 'stock' => 1]);
        $pickup = json_decode(DB::table('orders')->value('pickup_details'), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('A-01', $pickup['locker']);
        $this->assertSame('Sertakan kabel.', $pickup['notes']);
    }
}
