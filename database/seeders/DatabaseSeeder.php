<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\Category;
use App\Models\DailyMenu;
use App\Models\FoodItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SpecialOrder;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@catering.test'],
            [
                'name' => 'Admin Dapur Rasa',
                'password' => Hash::make('password'),
                'phone' => '081234567890',
                'address' => 'Jl. Kuliner No. 10, Jakarta Pusat',
                'role' => 'admin',
            ]
        );

        $customer = User::firstOrCreate(
            ['email' => 'budi@gmail.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'phone' => '085712345678',
                'address' => 'Komplek Griya Indah Blok B3, Jakarta Selatan',
                'role' => 'customer',
            ]
        );

        // 2. Categories
        $categoriesData = [
            [
                'name' => 'Menu Paket Nasi Box',
                'slug' => 'paket-nasi-box',
                'icon' => 'box',
                'description' => 'Paket makanan lengkap bergizi, higienis, dan pas untuk santap siang harian.',
            ],
            [
                'name' => 'Lauk & Masakan Nusantara',
                'slug' => 'lauk-nusantara',
                'icon' => 'bowl-rice',
                'description' => 'Pilihan lauk pauk olahan daging, ayam, dan ikan dengan bumbu rempah otentik.',
            ],
            [
                'name' => 'Sayur & Pendamping Sehat',
                'slug' => 'sayur-pendamping',
                'icon' => 'leaf',
                'description' => 'Aneka tumisan sayuran segar, lalapan, tahu, tempe, dan sambal khas.',
            ],
            [
                'name' => 'Minuman & Pencuci Mulut',
                'slug' => 'minuman-dessert',
                'icon' => 'glass-water',
                'description' => 'Minuman segar tradisional dan buah potong penyegar hari.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 3. Food Items
        $foodsData = [
            [
                'category_id' => $categories['paket-nasi-box']->id,
                'name' => 'Nasi Ayam Bakar Madu Komplit',
                'slug' => 'nasi-ayam-bakar-madu-komplit',
                'description' => 'Nasi putih pulen, ayam bakar madu manis gurih, tempe bacem, lalapan, dan sambal terasi segar.',
                'price' => 28000,
                'image_url' => 'https://images.unsplash.com/photo-1626777552726-4a6b54c97e46?w=600&auto=format&fit=crop&q=80',
                'portion_info' => '1 Kotak Box Lengkap',
                'is_spicy' => false,
                'is_signature' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['paket-nasi-box']->id,
                'name' => 'Nasi Rendang Sapi Padang Asli',
                'slug' => 'nasi-rendang-sapi-padang-asli',
                'description' => 'Nasi hangat dengan rendang daging sapi empuk khas Minang, daun singkong rebus, dan sambal ijo.',
                'price' => 35000,
                'image_url' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&auto=format&fit=crop&q=80',
                'portion_info' => '1 Kotak Box Lengkap',
                'is_spicy' => true,
                'is_signature' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['paket-nasi-box']->id,
                'name' => 'Nasi Ayam Geprek Sambal Bawang',
                'slug' => 'nasi-ayam-geprek-sambal-bawang',
                'description' => 'Ayam krispi digeprek dengan sambal bawang pedas nampol, timun, dan tahu renyah.',
                'price' => 24000,
                'image_url' => 'https://images.unsplash.com/photo-1562967914-608f82629710?w=600&auto=format&fit=crop&q=80',
                'portion_info' => '1 Kotak Box Lengkap',
                'is_spicy' => true,
                'is_signature' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['paket-nasi-box']->id,
                'name' => 'Nasi Ikan Dori Asam Manis',
                'slug' => 'nasi-ikan-dori-asam-manis',
                'description' => 'Fillet ikan dori lembut berbalut tepung renyah dengan saus asam manis nanas segar.',
                'price' => 30000,
                'image_url' => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?w=600&auto=format&fit=crop&q=80',
                'portion_info' => '1 Kotak Box Lengkap',
                'is_spicy' => false,
                'is_signature' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['lauk-nusantara']->id,
                'name' => 'Dendeng Balado Basah Spesial',
                'slug' => 'dendeng-balado-basah-spesial',
                'description' => 'Irisan daging sapi empuk gurih dengan siraman cabe merah keriting dan aroma jeruk purut.',
                'price' => 32000,
                'image_url' => 'https://images.unsplash.com/photo-1544025162-d76694265947?w=600&auto=format&fit=crop&q=80',
                'portion_info' => '1 Porsi (2 potong)',
                'is_spicy' => true,
                'is_signature' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['lauk-nusantara']->id,
                'name' => 'Ayam Goreng Lengkuas Gurih',
                'slug' => 'ayam-goreng-lengkuas-gurih',
                'description' => 'Ayam ungkep rempah dengan taburan serundeng lengkuas harum yang renyah.',
                'price' => 22000,
                'image_url' => 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?w=600&auto=format&fit=crop&q=80',
                'portion_info' => '1 Potong Ayam (Paha/Dada)',
                'is_spicy' => false,
                'is_signature' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['sayur-pendamping']->id,
                'name' => 'Tumis Buncis Jagung Manis Bakso',
                'slug' => 'tumis-buncis-jagung-manis-bakso',
                'description' => 'Buncis muda renyah ditumis bersama pipilan jagung manis dan irisan bakso sapi gurih.',
                'price' => 14000,
                'image_url' => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=600&auto=format&fit=crop&q=80',
                'portion_info' => '1 Mangkok Porsi',
                'is_spicy' => false,
                'is_signature' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['sayur-pendamping']->id,
                'name' => 'Sayur Asam Segar Batavia',
                'slug' => 'sayur-asam-segar-batavia',
                'description' => 'Kuah sayur asam legit dengan jagung, labu siam, kacang panjang, dan melinjo segar.',
                'price' => 12000,
                'image_url' => 'https://images.unsplash.com/photo-1547496502-affa22d38842?w=600&auto=format&fit=crop&q=80',
                'portion_info' => '1 Mangkok Porsi',
                'is_spicy' => false,
                'is_signature' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['minuman-dessert']->id,
                'name' => 'Es Teh Lemon Sereh Segar',
                'slug' => 'es-teh-lemon-sereh-segar',
                'description' => 'Seduhan teh melati wangi dengan perasan lemon asli dan geprekan batang sereh dingin menyejukkan.',
                'price' => 8000,
                'image_url' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=600&auto=format&fit=crop&q=80',
                'portion_info' => 'Cup 500ml',
                'is_spicy' => false,
                'is_signature' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['minuman-dessert']->id,
                'name' => 'Puding Coklat Saus Vla Vanilla',
                'slug' => 'puding-coklat-saus-vla-vanilla',
                'description' => 'Puding coklat pekat lembut berpadu vla vanilla wangi yang manis pas.',
                'price' => 10000,
                'image_url' => 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?w=600&auto=format&fit=crop&q=80',
                'portion_info' => '1 Cup Porsi',
                'is_spicy' => false,
                'is_signature' => true,
                'is_active' => true,
            ],
        ];

        $foodModels = [];
        foreach ($foodsData as $item) {
            $foodModels[$item['slug']] = FoodItem::firstOrCreate(['slug' => $item['slug']], $item);
        }

        // 4. Daily Menus (Menu Harian: Senin - Minggu)
        $menuSchedule = [
            'monday' => [
                ['slug' => 'nasi-ayam-bakar-madu-komplit', 'quota' => 40, 'badge' => 'Spesial Senin Semangat'],
                ['slug' => 'tumis-buncis-jagung-manis-bakso', 'quota' => 30, 'badge' => null],
                ['slug' => 'es-teh-lemon-sereh-segar', 'quota' => 50, 'badge' => null],
            ],
            'tuesday' => [
                ['slug' => 'nasi-rendang-sapi-padang-asli', 'quota' => 35, 'badge' => 'Favorit Pelanggan'],
                ['slug' => 'sayur-asam-segar-batavia', 'quota' => 25, 'badge' => null],
                ['slug' => 'puding-coklat-saus-vla-vanilla', 'quota' => 30, 'badge' => null],
            ],
            'wednesday' => [
                ['slug' => 'nasi-ayam-geprek-sambal-bawang', 'quota' => 45, 'badge' => 'Rabu Pedas Nikmat'],
                ['slug' => 'ayam-goreng-lengkuas-gurih', 'quota' => 30, 'badge' => null],
                ['slug' => 'es-teh-lemon-sereh-segar', 'quota' => 50, 'badge' => null],
            ],
            'thursday' => [
                ['slug' => 'nasi-ikan-dori-asam-manis', 'quota' => 30, 'badge' => 'Menu Sehat Kamis'],
                ['slug' => 'tumis-buncis-jagung-manis-bakso', 'quota' => 30, 'badge' => null],
                ['slug' => 'puding-coklat-saus-vla-vanilla', 'quota' => 30, 'badge' => null],
            ],
            'friday' => [
                ['slug' => 'nasi-ayam-bakar-madu-komplit', 'quota' => 50, 'badge' => 'Promo Berkah Jumat'],
                ['slug' => 'dendeng-balado-basah-spesial', 'quota' => 35, 'badge' => 'Chef Signature'],
                ['slug' => 'sayur-asam-segar-batavia', 'quota' => 35, 'badge' => null],
                ['slug' => 'es-teh-lemon-sereh-segar', 'quota' => 60, 'badge' => null],
            ],
            'saturday' => [
                ['slug' => 'nasi-rendang-sapi-padang-asli', 'quota' => 40, 'badge' => 'Weekend Spesial'],
                ['slug' => 'nasi-ayam-geprek-sambal-bawang', 'quota' => 35, 'badge' => null],
                ['slug' => 'puding-coklat-saus-vla-vanilla', 'quota' => 40, 'badge' => null],
            ],
            'sunday' => [
                ['slug' => 'nasi-ayam-bakar-madu-komplit', 'quota' => 35, 'badge' => 'Family Package'],
                ['slug' => 'nasi-ikan-dori-asam-manis', 'quota' => 25, 'badge' => null],
                ['slug' => 'es-teh-lemon-sereh-segar', 'quota' => 40, 'badge' => null],
            ],
        ];

        DailyMenu::truncate();
        foreach ($menuSchedule as $day => $items) {
            foreach ($items as $item) {
                if (isset($foodModels[$item['slug']])) {
                    DailyMenu::create([
                        'food_item_id' => $foodModels[$item['slug']]->id,
                        'day_of_week' => $day,
                        'quota' => $item['quota'],
                        'ordered_count' => rand(3, 12),
                        'is_available' => true,
                        'badge_label' => $item['badge'],
                    ]);
                }
            }
        }

        // 5. Sample Regular Order
        $sampleOrder = Order::create([
            'order_number' => 'ORD-' . strtoupper(Str::random(6)),
            'user_id' => $customer->id,
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '085712345678',
            'customer_email' => 'budi@gmail.com',
            'delivery_address' => 'Komplek Griya Indah Blok B3 No. 12, Cilandak, Jakarta Selatan',
            'delivery_date' => now()->toDateString(),
            'delivery_time_slot' => 'Siang (11:30 - 13:00)',
            'payment_method' => 'cod',
            'subtotal' => 56000,
            'delivery_fee' => 10000,
            'total_amount' => 66000,
            'customer_notes' => 'Tolong sambalnya dipisah ya min, terima kasih!',
            'status' => 'cooking',
        ]);

        OrderItem::create([
            'order_id' => $sampleOrder->id,
            'food_item_id' => $foodModels['nasi-ayam-bakar-madu-komplit']->id,
            'food_name' => 'Nasi Ayam Bakar Madu Komplit',
            'unit_price' => 28000,
            'quantity' => 2,
            'subtotal' => 56000,
        ]);

        // 6. Sample Special Order (Pesanan Khusus / Custom Catering)
        $sampleSpecialOrder = SpecialOrder::create([
            'special_order_number' => 'SPO-' . strtoupper(Str::random(6)),
            'user_id' => $customer->id,
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '085712345678',
            'customer_email' => 'budi@gmail.com',
            'delivery_address' => 'Gedung Wisma Niaga Lt. 5 (Ruang Meeting A), Sudirman',
            'event_type' => 'Katering Kantor / Rapat',
            'event_date' => now()->addDays(3)->toDateString(),
            'event_time' => '12:00',
            'portion_count' => 35,
            'budget_estimate' => 1200000,
            'menu_request' => 'Menu paket bento box untuk meeting direksi: Nasi liwet wangi, Ayam Bakar Madu, tumisan buncis bakso, buah potong semangka/melon, dan air mineral.',
            'dietary_notes' => 'Ada 3 orang yang tidak makan pedas sama sekali (alergi cabe).',
            'additional_notes' => 'Mohon disertakan invoice cetak atas nama PT Solusi Digital.',
            'status' => 'pending',
            'admin_price_quote' => 1150000,
            'admin_response' => 'Halo Bapak Budi, permintaan sudah kami terima dan dapat kami sanggupi. Harga per porsi kami berikan diskon khusus rapat.',
        ]);

        // 7. App Notifications
        AppNotification::create([
            'user_id' => null, // Notification for Admin
            'type' => 'order_new',
            'title' => 'Pesanan Baru Masuk!',
            'message' => 'Pesanan #' . $sampleOrder->order_number . ' senilai Rp 66.000 dari Budi Santoso.',
            'action_url' => '/admin/orders',
            'order_id' => $sampleOrder->id,
            'is_read' => false,
        ]);

        AppNotification::create([
            'user_id' => null, // Notification for Admin
            'type' => 'special_order_new',
            'title' => 'Permintaan Pesanan Khusus Baru!',
            'message' => 'Pesanan Khusus #' . $sampleSpecialOrder->special_order_number . ' (Katering Kantor, 35 Pax) dari Budi Santoso.',
            'action_url' => '/admin/special-orders',
            'special_order_id' => $sampleSpecialOrder->id,
            'is_read' => false,
        ]);
    }
}
