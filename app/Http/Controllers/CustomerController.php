<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Category;
use App\Models\DailyMenu;
use App\Models\FoodItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SpecialOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Halaman Utama Menu Harian Pemesanan Makanan
     */
    public function index(Request $request): View
    {
        $todayEnglish = strtolower(now()->format('l'));
        $selectedDay = $request->query('day', $todayEnglish);

        if (!in_array($selectedDay, ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'])) {
            $selectedDay = $todayEnglish;
        }

        $dailyMenus = DailyMenu::with('foodItem.category')
            ->where('day_of_week', $selectedDay)
            ->where('is_available', true)
            ->get();

        $categories = Category::withCount(['foodItems'])->get();

        $unreadNotificationsCount = AppNotification::where('is_read', false)->count();

        return view('customer.home', compact(
            'dailyMenus',
            'categories',
            'selectedDay',
            'todayEnglish',
            'unreadNotificationsCount'
        ));
    }

    /**
     * Halaman Tersendiri untuk Pesanan Khusus (Custom Catering / Acara)
     */
    public function specialOrderForm(): View
    {
        return view('customer.special-order');
    }

    /**
     * Simpan Permintaan Pesanan Khusus
     */
    public function storeSpecialOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_phone' => 'required|string|max:25',
            'customer_email' => 'nullable|email|max:150',
            'delivery_address' => 'required|string',
            'event_type' => 'required|string',
            'event_date' => 'required|date|after_or_equal:today',
            'event_time' => 'required|string',
            'portion_count' => 'required|integer|min:5',
            'budget_estimate' => 'nullable|numeric|min:0',
            'menu_request' => 'required|string',
            'dietary_notes' => 'nullable|string',
            'additional_notes' => 'nullable|string',
        ]);

        $specialOrderNumber = 'SPO-' . strtoupper(Str::random(6));

        $specialOrder = SpecialOrder::create([
            'special_order_number' => $specialOrderNumber,
            'user_id' => auth()->id() ?? null,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'],
            'delivery_address' => $validated['delivery_address'],
            'event_type' => $validated['event_type'],
            'event_date' => $validated['event_date'],
            'event_time' => $validated['event_time'],
            'portion_count' => $validated['portion_count'],
            'budget_estimate' => $validated['budget_estimate'],
            'menu_request' => $validated['menu_request'],
            'dietary_notes' => $validated['dietary_notes'],
            'additional_notes' => $validated['additional_notes'],
            'status' => 'pending',
        ]);

        // Kirim Notifikasi ke Admin
        AppNotification::create([
            'user_id' => null, // null = target Admin
            'type' => 'special_order_new',
            'title' => 'Permintaan Pesanan Khusus Baru Masuk!',
            'message' => 'Pesanan Khusus #' . $specialOrder->special_order_number . ' (' . $specialOrder->event_type . ', ' . $specialOrder->portion_count . ' Porsi) dari ' . $specialOrder->customer_name . '.',
            'action_url' => '/admin/special-orders',
            'special_order_id' => $specialOrder->id,
            'is_read' => false,
        ]);

        return redirect()->route('tracking', ['number' => $specialOrder->special_order_number])
            ->with('success', 'Permintaan pesanan khusus Anda berhasil dikirim! Tim kami akan segera meninjau dan menghubungi Anda.');
    }

    /**
     * Simpan Pemesanan Reguler / Harian
     */
    public function storeOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_phone' => 'required|string|max:25',
            'customer_email' => 'nullable|email|max:150',
            'delivery_address' => 'required|string',
            'delivery_date' => 'required|date',
            'delivery_time_slot' => 'required|string',
            'payment_method' => 'required|in:cod,transfer_bank,qris',
            'customer_notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.food_item_id' => 'required|exists:food_items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $subtotal = 0;
        $orderItemsData = [];

        foreach ($validated['items'] as $item) {
            $food = FoodItem::findOrFail($item['food_item_id']);
            $qty = (int) $item['quantity'];
            $itemSubtotal = $food->price * $qty;
            $subtotal += $itemSubtotal;

            $orderItemsData[] = [
                'food_item_id' => $food->id,
                'food_name' => $food->name,
                'unit_price' => $food->price,
                'quantity' => $qty,
                'subtotal' => $itemSubtotal,
            ];
        }

        $deliveryFee = 10000; // Flat delivery fee
        $totalAmount = $subtotal + $deliveryFee;
        $orderNumber = 'ORD-' . strtoupper(Str::random(6));

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => auth()->id() ?? null,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'],
            'delivery_address' => $validated['delivery_address'],
            'delivery_date' => $validated['delivery_date'],
            'delivery_time_slot' => $validated['delivery_time_slot'],
            'payment_method' => $validated['payment_method'],
            'subtotal' => $subtotal,
            'delivery_fee' => $deliveryFee,
            'total_amount' => $totalAmount,
            'customer_notes' => $validated['customer_notes'],
            'status' => 'pending',
        ]);

        foreach ($orderItemsData as $itemData) {
            $order->items()->create($itemData);
            
            // Tambahkan ordered_count pada daily_menu hari terkait jika ada
            $dayOfWeek = strtolower(date('l', strtotime($validated['delivery_date'])));
            DailyMenu::where('food_item_id', $itemData['food_item_id'])
                ->where('day_of_week', $dayOfWeek)
                ->increment('ordered_count', $itemData['quantity']);
        }

        // Kirim Notifikasi ke Admin
        AppNotification::create([
            'user_id' => null, // null = target Admin
            'type' => 'order_new',
            'title' => 'Pesanan Baru Masuk!',
            'message' => 'Pesanan #' . $order->order_number . ' senilai Rp ' . number_format($totalAmount, 0, ',', '.') . ' dari ' . $order->customer_name . '.',
            'action_url' => '/admin/orders',
            'order_id' => $order->id,
            'is_read' => false,
        ]);

        return redirect()->route('tracking', ['number' => $order->order_number])
            ->with('success', 'Pesanan Anda berhasil dibuat! Nomor pesanan Anda adalah ' . $order->order_number);
    }

    /**
     * Halaman Cek Status / Tracking Pesanan
     */
    public function tracking(Request $request): View
    {
        $number = trim($request->query('number', ''));
        $order = null;
        $specialOrder = null;

        if ($number) {
            if (str_starts_with($number, 'SPO-')) {
                $specialOrder = SpecialOrder::where('special_order_number', $number)->first();
            } else {
                $order = Order::with('items')->where('order_number', $number)->first();
                if (!$order) {
                    $specialOrder = SpecialOrder::where('special_order_number', $number)->first();
                }
            }
        }

        return view('customer.tracking', compact('number', 'order', 'specialOrder'));
    }
}
