<?php

use App\Models\AppNotification;
use App\Models\Category;
use App\Models\DailyMenu;
use App\Models\FoodItem;
use App\Models\Order;
use App\Models\SpecialOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * @return array{category: Category, foodItem: FoodItem}
 */
function makeScheduledFoodItem(int $price = 15000, int $quota = 10, int $orderedCount = 0): array
{
    $category = Category::create([
        'name' => 'Menu Harian',
        'slug' => 'menu-harian-'.uniqid(),
    ]);

    $foodItem = FoodItem::create([
        'category_id' => $category->id,
        'name' => 'Nasi Uduk Ayam',
        'slug' => 'nasi-uduk-ayam-'.uniqid(),
        'description' => 'Nasi uduk dengan ayam goreng.',
        'price' => $price,
        'is_active' => true,
    ]);

    DailyMenu::create([
        'food_item_id' => $foodItem->id,
        'day_of_week' => strtolower(now()->format('l')),
        'quota' => $quota,
        'ordered_count' => $orderedCount,
        'is_available' => true,
    ]);

    return ['category' => $category, 'foodItem' => $foodItem];
}

/**
 * @return array<string, mixed>
 */
function orderPayload(FoodItem $foodItem, array $overrides = []): array
{
    return array_merge([
        'customer_name' => 'Budi Santoso',
        'customer_phone' => '08123456789',
        'delivery_address' => 'Jl. Anggrek No. 12',
        'delivery_date' => now()->toDateString(),
        'delivery_time_slot' => Order::DELIVERY_TIME_SLOTS[1],
        'payment_method' => 'cod',
        'items' => [
            ['food_item_id' => $foodItem->id, 'quantity' => 2],
        ],
    ], $overrides);
}

it('membuat pesanan tamu tanpa email dan mengirim notifikasi ke admin', function () {
    $foodItem = makeScheduledFoodItem()['foodItem'];

    $response = $this->post(route('order.store'), orderPayload($foodItem));

    $order = Order::first();

    expect($order)->not->toBeNull()
        ->and($order->status)->toBe('pending')
        ->and($order->customer_email)->toBeNull()
        ->and((float) $order->total_amount)->toBe(40000.0)
        ->and($order->items)->toHaveCount(1);

    $response->assertRedirect(route('tracking', ['number' => $order->order_number]));

    expect(AppNotification::forAdmin()->where('type', 'order_new')->count())->toBe(1);
});

it('menolak pesanan melebihi kuota menu harian', function () {
    $foodItem = makeScheduledFoodItem(quota: 10, orderedCount: 9)['foodItem'];

    $response = $this->post(route('order.store'), orderPayload($foodItem));

    $response->assertSessionHasErrors('items');

    expect(Order::count())->toBe(0);
});

it('menolak pesanan dengan tanggal pengantaran yang sudah lewat', function () {
    $foodItem = makeScheduledFoodItem()['foodItem'];

    $response = $this->post(route('order.store'), orderPayload($foodItem, [
        'delivery_date' => now()->subDay()->toDateString(),
    ]));

    $response->assertSessionHasErrors('delivery_date');

    expect(Order::count())->toBe(0);
});

it('membuat pesanan khusus tamu tanpa email dan mengirim notifikasi ke admin', function () {
    $response = $this->post(route('special-order.store'), [
        'customer_name' => 'Ibu Rina',
        'customer_phone' => '08129876543',
        'delivery_address' => 'Gedung Serbaguna Lt. 2',
        'event_type' => 'Tumpengan & Syukuran',
        'event_date' => now()->addDays(2)->toDateString(),
        'event_time' => '11:30',
        'portion_count' => 20,
        'menu_request' => 'Nasi kuning lengkap',
    ]);

    $specialOrder = SpecialOrder::first();

    expect($specialOrder)->not->toBeNull()
        ->and($specialOrder->status)->toBe('pending')
        ->and($specialOrder->customer_email)->toBeNull();

    $response->assertRedirect(route('tracking', ['number' => $specialOrder->special_order_number]));

    expect(AppNotification::forAdmin()->where('type', 'special_order_new')->count())->toBe(1);
});

it('membuat notifikasi pelanggan saat admin mengubah status pesanan', function () {
    $user = User::factory()->create();
    $foodItem = makeScheduledFoodItem()['foodItem'];

    $order = Order::create([
        'order_number' => 'ORD-NOTIF1',
        'user_id' => $user->id,
        'customer_name' => $user->name,
        'customer_phone' => '08123456789',
        'delivery_address' => 'Jl. Anggrek No. 12',
        'delivery_date' => now()->toDateString(),
        'delivery_time_slot' => Order::DELIVERY_TIME_SLOTS[1],
        'payment_method' => 'cod',
        'subtotal' => 15000,
        'delivery_fee' => 10000,
        'total_amount' => 25000,
        'status' => 'pending',
    ]);

    $order->items()->create([
        'food_item_id' => $foodItem->id,
        'food_name' => $foodItem->name,
        'unit_price' => 15000,
        'quantity' => 1,
        'subtotal' => 15000,
    ]);

    $order->update(['status' => 'confirmed']);

    $notification = AppNotification::where('user_id', $user->id)->first();

    expect($notification)->not->toBeNull()
        ->and($notification->type)->toBe('order_status')
        ->and($notification->message)->toContain('Dikonfirmasi');

    expect(AppNotification::forAdmin()->count())->toBe(0);
});

it('membuat notifikasi pelanggan saat admin memberi penawaran pesanan khusus', function () {
    $user = User::factory()->create();

    $specialOrder = SpecialOrder::create([
        'special_order_number' => 'SPO-NOTIF1',
        'user_id' => $user->id,
        'customer_name' => $user->name,
        'customer_phone' => '08123456789',
        'delivery_address' => 'Gedung Serbaguna Lt. 2',
        'event_type' => 'Tumpengan & Syukuran',
        'event_date' => now()->addDays(2)->toDateString(),
        'event_time' => '11:30',
        'portion_count' => 20,
        'menu_request' => 'Nasi kuning lengkap',
        'status' => 'pending',
    ]);

    $specialOrder->update([
        'status' => 'approved',
        'admin_price_quote' => 1500000,
        'admin_response' => 'Bisa kami penuhi.',
    ]);

    $notification = AppNotification::where('user_id', $user->id)->first();

    expect($notification)->not->toBeNull()
        ->and($notification->type)->toBe('special_order_status')
        ->and($notification->message)->toContain('1.500.000');
});
